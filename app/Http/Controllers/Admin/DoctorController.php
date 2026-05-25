<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Specialty;


class DoctorController extends Controller
{

    public function index()
    {
        $doctors = User::doctors()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        $specialties = Specialty::all();
        return view('doctors.create', compact('specialties'));
    }

    public function store(Request $request)
    {

        //dd($request->all());

        $rules = [
            'name' => 'required|min:3',
            'email' =>'required|email',
            'cedula' => 'required|digits:10',
            'address' => 'nullable|min:6',
            'phone' => 'required|digits:10',
        ];
        $messages =[
            'name.required' => 'El nombre del medico es obligatorio',
            'name.min' => 'El nombre del medico debe tener más de 3 caracteres',
            'email.required' => 'El correo electronico es obligatorio',
            'email.email' => 'El correo electronico es obligatorio',
            'cedula.required' => 'La cédula es obligatorio',
            'cedula.digits' => 'La cedula debe tener 10 dígitos',
            'address.min' => 'La dirección debe tener al menos 6 caracteres',
            'phone.required' => 'El número de telefono /movil es obligatorio',
            'phone.digits' => 'El número de telefono debe tener 10 digitos',
        ];
        $this->validate($request, $rules, $messages);

        $user = User::create(
            $request->only('name', 'email', 'cedula','address', 'phone')
            + [
                'role' => 'doctor',
                'password' => bcrypt($request->input('password'))
            ]
        );
        $user->specialties()->attach($request->input('specialties'));

        $notification = 'El médico se ha registrado Correctamente';
        return redirect('/medicos')->with(compact('notification'));
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $doctor = User::doctors()->findOrFail($id);

        $specialties = Specialty::all();
        $specialty_ids = $doctor->specialties()->pluck('specialties.id');

        return view('doctors.edit', compact('doctor','specialties','specialty_ids'));
    }
    public function update(Request $request, string $id)
    {
         $rules = [
            'name' => 'required|min:3',
            'email' =>'required|email',
            'cedula' => 'required|digits:10',
            'address' => 'nullable|min:6',
            'phone' => 'required|digits:10',
        ];
        $messages =[
            'name.required' => 'El nombre del medico es obligatorio',
            'name.min' => 'El nombre del medico debe tener más de 3 caracteres',
            'email.required' => 'El correo electronico es obligatorio',
            'email.email' => 'El correo electronico es obligatorio',
            'cedula.required' => 'La cédula es obligatorio',
            'cedula.digits' => 'La cedula debe tener 10 dígitos',
            'address.min' => 'La dirección debe tener al menos 6 caracteres',
            'phone.required' => 'El número de telefono /movil es obligatorio',
            'phone.digits' => 'El número de telefono debe tener 10 digitos',
        ];
        $this->validate($request, $rules, $messages);
        $user = User::doctors()->findOrFail($id);

        $data = $request->only('name', 'email', 'cedula','address', 'phone');
        $password = $request->input('password');

        if($password)
            $data['password'] = bcrypt($password);
        $user->fill($data);
        $user->save();
        $user->specialties()->sync($request->input('specialties'));

        $notification = 'La informacion del Médico se ha actualizado correctamente';
        return redirect('/medicos')->with(compact('notification'));
    }

    public function destroy($id)
    {
        $user = User::doctors()->findOrFail($id);
        $doctorName = $user->name;
        $user->delete();
        $notification = "El médico $doctorName se ha eliminado correctamente";

        return redirect('/medicos')->with(compact('notification'));
    }
}
