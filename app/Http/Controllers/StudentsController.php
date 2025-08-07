<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    protected $students = [
             [
                 'id' => 1,
                 'username' => 'vincent',
                 'nama' => 'Vincent',
                 'kelas' => '12 TKJ 1',
                 'hobi' => 'Futsal',
                 'foto' => '/images/tach2.jpeg',
                 'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
             ],
             [
                 'id' => 2,
                 'username' => 'gibson',
                 'nama' => 'Gibson',
                 'kelas' => '12 TKJ 1',
                 'hobi' => 'Ngoding',
                 'foto' => '/images/tach2.jpeg',
                 'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
             ],
             [
                 'id' => 3,
                 'username' => 'ferdiansyah',
                 'nama' => 'Ferdiansyah',
                 'kelas' => '12 TKJ 1',
                 'hobi' => 'Menari',
                 'foto' => '/images/tach2.jpeg',
                 'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'
             ],
             [
                 'id' => 4,
                 'username' => 'liko',
                 'nama' => 'Liko',
                 'kelas' => '12 TKJ 1',
                 'hobi' => 'Desain Grafis',
                 'foto' => '/images/tach2.jpeg',
                 'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
             ]
         ];

         public function index()
         {
             return view('students.index', ['students' => $this->students]);
         }
         public function show($studentId)
         {
             $student = collect($this->students)->firstWhere('id', $studentId);
             return view('students.show', ['student' => $student]);
         }
}
?>