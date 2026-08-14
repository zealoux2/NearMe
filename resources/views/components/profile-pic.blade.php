<img
    src="{{ $comment->user->profile_picture
        ? Storage::url($comment->user->profile_picture)
        : asset(
            $comment->user->gender === 'Female'
                ? 'images/profile/default_female.png'
                : 'images/profile/default_male.png'
        ) }}"
    class="w-11 h-11 rounded-full object-cover shrink-0 mt-1"
>