<?php

namespace App\Http\Controllers\Api\V2;

use App\Models\Conversation;
use App\Http\Resources\V2\ConversationCollection;
use App\Http\Resources\V2\MessageCollection;
use App\Mail\ConversationMailManager;
use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Mail;

class ChatController extends Controller
{

    public function conversations()
    {
        $conversations = Conversation::where('sender_id', auth()->user()->id)->latest('id')->paginate(10);
        return new ConversationCollection($conversations);
    }

    public function messages($id)
    {
        if(!empty($id)){
            $messages = Message::where('conversation_id', $id)->latest('id')->paginate(15);
        }else{
            $messages = Message::where('user_id', auth()->user()->id)->latest()->paginate(15);
        }
        return new MessageCollection($messages);
    }

    public function insert_message(Request $request)
    {
        $message = new Message;
        if($request->conversation_id){
            $message->conversation_id = $request->conversation_id;
        }
        $message->branch_id = auth()->user()->branch_id;
        $message->user_id = auth()->user()->id;
        $message->image = $request->imageId;
        $message->message = $request->message;
        $message->save();
        if($request->conversation_id){
            $conversation = $message->conversation;
            if ($conversation->sender_id == $request->user_id) {
                $conversation->receiver_viewed = "1";
            } elseif ($conversation->receiver_id == $request->user_id) {
                $conversation->sender_viewed = "1";
            }
            $conversation->save();
        }
        $messages = Message::where('id', $message->id)->paginate(1);
        return new MessageCollection($messages);
    }

    public function get_new_messages($conversation_id, $last_message_id)
    {
        $count = unseenMessageCount(auth()->user()->id);
        if($count > 0){
            $this->update_unseen();
        }
        $messages = Message::where('user_id', auth()->user()->id)->where('id', '>', $last_message_id)->where('receiver_viewed','!=',0)->latest('id')->paginate(10);
        return new MessageCollection($messages);
    }

    public function create_conversation(Request $request)
    {
        // $seller_user = Product::findOrFail($request->product_id)->user;
        $user = User::find(auth()->user()->id);
        $conversation = new Conversation;
        $conversation->sender_id = $user->id;
        $conversation->branch_id = $user->branch_id;//Product::findOrFail($request->product_id)->user->id;
        $conversation->title = $request->title;
        $conversation->save();

        if ($conversation->id) {
            $message = new Message;
            $message->conversation_id = $conversation->id;
            $message->user_id = $user->id;
            $message->message = $request->message;
            $message->save();
            // if ($message->save()) {
            //     $this->send_message_to_seller($conversation, $message, $seller_user, $user);
            // }
        }

        return response()->json([
            'result' => true,
             'conversation_id' => $conversation->id,
            // 'shop_name' => $conversation->receiver->user_type == 'admin' ? 'In House Product' : $conversation->receiver->shop->name,
            // 'shop_logo' => $conversation->receiver->user_type == 'admin' ? uploaded_asset(get_setting('header_logo'))  : uploaded_asset($conversation->receiver->shop->logo),
            'title'=> $conversation->title,
            'message' => translate("Conversation created")
        ]);
    }

    public function send_message_to_seller($conversation, $message, $seller_user, $user)
    {
        $array['view'] = 'emails.conversation';
        $array['subject'] = 'Sender:- ' . $user->name;
        $array['from'] = env('MAIL_FROM_ADDRESS');
        $array['content'] = 'Hi! You recieved a message from ' . $user->name . '.';
        $array['sender'] = $user->name;

        if ($seller_user->type == 'admin') {
            $array['link'] = route('conversations.admin_show', encrypt($conversation->id));
        } else {
            $array['link'] = route('conversations.show', encrypt($conversation->id));
        }

        $array['details'] = $message->message;

        try {
            Mail::to($conversation->receiver->email)->queue(new ConversationMailManager($array));
        } catch (\Exception $e) {
            //dd($e->getMessage());
        }
    }
    
    public function update_unseen()
    {
        $messages = Message::where('user_id', auth()->user()->id)->where('sender_viewed',0)->get();
        foreach($messages as $message) {
            if($message->sender_viewed == 0){
                $updateMessage = Message::find($message->id);
                $updateMessage->sender_viewed = 1;
                $updateMessage->save();
            }
        }
    }
}
