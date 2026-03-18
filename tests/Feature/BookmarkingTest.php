<?php

use App\Models\Post;
use App\Models\User;

test('A post can be bookmarked by a user', function () {
    $post = Post::factory()->create();

    $user = User::factory()->create();

    $user->bookmark($post);

    $this->assertDatabaseHas('bookmarks', [
        'user_id' => $user->id,
        'post_id' => $post->id,
    ]);

    expect($user->bookmarks)->toHaveCount(1);
});
