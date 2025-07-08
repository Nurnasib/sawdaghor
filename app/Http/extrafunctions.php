<?php


if (!function_exists('imageupload')) {
    /**
     *
     * @return integer
     */
     function imageUpload($request, $name, $existingImage = null)
    {
        // Check if a new file is being uploaded
        if ($request->hasFile($name)) {
            $file = $request->file($name);
            $fileName = $name . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = '/uploads/file/' . $fileName;
            $file->move(public_path('/uploads/file/'), $fileName);

        }

        return $existingImage;
    }


}
