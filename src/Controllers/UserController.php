<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function __construct()
    {
        // kasutajate haldus ainult sisselogitud kasutajale
        if (!auth()) {
            redirect('/login');
            die;
        }
    }

    public function index()
    {
        $users = User::all();
        view('users/index', compact('users'));
    }

    public function create()
    {
        $error = $_GET['error'] ?? null;
        view('users/create', compact('error'));
    }

    public function store()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return redirect('/users/create?error=invalid');
        }
        if (User::where('email', $email)) {
            return redirect('/users/create?error=taken');
        }

        $user = new User();
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_BCRYPT);
        $user->save();
        redirect('/users');
    }

    public function view()
    {
        $user = $this->findOr404();
        view('users/view', compact('user'));
    }

    public function edit()
    {
        $user = $this->findOr404();
        $error = $_GET['error'] ?? null;
        view('users/edit', compact('user', 'error'));
    }

    public function update()
    {
        $user = $this->findOr404();
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect("/users/edit?id=$user->id&error=invalid");
        }
        foreach (User::where('email', $email) as $other) {
            if ($other->id != $user->id) {
                return redirect("/users/edit?id=$user->id&error=taken");
            }
        }

        $user->email = $email;
        // parool muutub ainult siis, kui uus on sisestatud
        if (!empty($_POST['password'])) {
            $user->password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }
        $user->save();
        redirect('/users');
    }

    public function destroy()
    {
        $user = $this->findOr404();
        $isMe = $user->id == $_SESSION['userId'];
        $user->delete();
        if ($isMe) {
            unset($_SESSION['userId']);
            return redirect('/');
        }
        redirect('/users');
    }

    private function findOr404(): User
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $id ? User::find($id) : false;
        if (!$user) {
            http_response_code(404);
            echo '<img src="https://http.cat/404"></img>';
            die;
        }
        return $user;
    }
}
