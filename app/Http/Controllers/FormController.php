<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\Profile;
use GuzzleHttp\Promise\Create;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use App\Models\People;
use Illuminate\View\View;

class FormController extends Controller
{
    public function showForm()
    {
        return view('welcome');
    }
    public function store(StoreRequest $request)
    {

        $nome = $request->input('nome');
        $email = $request->input('email');
        $verificarSeExiste = People::query()->where('email', $email)->exists();
        if($verificarSeExiste){
            return redirect()->route('index')->withErrors([
                'errorAccountExist'=>'Email já cadastrado'
            ]);
        }

        People::query()->create(['nome' => $nome, 'email' => $email]);

        return redirect()->route('index')->with([
            'sucess'=>'usuário cadastrado com sucesso!'
        ]);

    }
    public function allUsers(){
        $allUsers = People::query()->select('id','nome', 'email')->get();
        $allUsers = $allUsers->toArray();


        return view('allUsers',compact('allUsers'));
    }



    public function findUser(int $id)
    {
      $user =  People::query()->select('nome','id','email')->where('id', $id)->firstOrFail();


              return view('findUser',compact('user'));


    }

    public function deleteUserForm(int $id)
    {
       $idUser = $id;
       $userName = People::query()->find($id)->getAttribute('nome');
        $userEmail = People::query()->find($id)->getAttribute('email');


        return view('deleteUser',compact('idUser','userName','userEmail'));
    }

    public function deleteUserConfirm(int $id)
    {
        People::query()->find($id)->delete();

        return redirect()->route('allUsers')->with([
            'sucessDelete'=> 'usuario apagado com sucesso!'
        ]);
    }
    public function editUserForm(int $id){
        $user = People::query()->find($id)->attributesToArray();
       $userName = $user['nome'];
       $userEmail = $user['email'];


    return view('editUserForm',compact('id','userName','userEmail'));

    }
    public function editUserConfirm(int $id,Request $request){
        $nome = $request->input('nome');
        $email = $request->input('email');

        People::query()->find($id)->update(['nome' => $nome, 'email' => $email]);
        return redirect()->route('allUsers')->with([
            'sucessEdit' => 'usuario editado com sucesso!'
        ]);
    }

    public function showProfile()
    {
       $person = People::query()->findOrFail(1);

        $profile = $person->profile()->create([
            'apresentation' => 'olá, sou um usuário',
        ]);
    $profileUser = $person::with('profile')->findOrFail(1);
   $profileUserName = $profileUser->getAttribute('nome');
   $profileUserApresentation = $profileUser->getRelations()['profile']->getAttribute('apresentation');

        return view('profile',compact('profileUserName','profileUserApresentation'));
    }

    public function showPostsAllUsers()
    {
       //$person =  People::query()->findOrFail(2);
       // $posts =  $person->post()->create([
        //   'title'=> "Novo post",
        //'content'=> "olá, esse é meu post blá blá",
       // ]);
        $userPosts = People::with('post')->get();
//        if(true){
//            return redirect()->route('index')->withErrors([
//                'error' => 'deu errado',
//            ]);
//        }

      return view('showPostsAllUsers',compact('userPosts'));
    }
}

