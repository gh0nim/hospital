<?php

namespace App\Http\Controllers;

use App\Events\MyEvent;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{



    public function create(Request $request)
    {
        // Message::create([
        //     'user_id' => Auth::id(),
        //     'content' => 'Hello, world!'

        // ]);
    }


















    public function show_users()
    {
        $users = User::all();
        // dd($users);
        return view('dashboard.users', compact('users'));
    }
    public function user_posts($id)
    {
        $user_name = User::findOrFail($id);
        $user = User::find($id)->posts;
        $user_posts = DB::table('posts')->select('title')->where('user_id', $id)->get();
        $posts = Post::all();
        return view(
            'dashboard.user_posts',
            [
                'user_posts' => $user_posts,
                'user' => $user,
                'posts' => $posts,
                'user_name' => $user_name,

            ]
        );
    }
    public function edit(Request $request)
    {
        // return $request;
        // return view('dashboard.edit', [
        //     'user_id' => $request->user_id,
        //     'title_id' => $request->title_id,
        //     'title' => $request->title,
        //     'tag' => $request->tag,

        // ]);
    }

    public function update_store(Request $request)
    {

        DB::table('posts')
            ->where('user_id', $request->user_id)
            ->where('id', $request->title_id)
            ->update([
                'title' => $request->input('title'),
            ]);
        DB::table('tags')->update([

            'name' => $request->input('tags'),
        ]);

        return redirect()->route('dashboard');
        // return $request;

    }
    public function user_delete($user_id)
    {
        User::findOrFail($user_id)->delete();
        return redirect()->route('dashboard');
    }
}
