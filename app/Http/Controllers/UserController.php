<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::paginate(20);

        return view('user.index', compact('users'));
    }
    public function create(){
        return view('user.form');
    }
    public function store(Request $request){
        $request->validate([
        'name' => 'required|string|min:3|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);
    return redirect()->route('user.index')
        ->with('success', 'Sukses membuat User.');
    }

    public function exportExcel()
    {
        $users = User::all();
        
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Created At');

        $row = 2;
    foreach ($users as $user) {
        $sheet->setCellValue('A' . $row, $user->id);
        $sheet->setCellValue('B' . $row, $user->name);
        $sheet->setCellValue('C' . $row, $user->email);
        $sheet->setCellValue('D' . $row, $user->created_at);
        $row++;
    }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'users.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
    }

    public function exportMemberCard($id)
    {
        $user = User::findOrFail($id);
        $pdf = Pdf::loadView('pdf.member', compact('user'));
        return $pdf->download('member.pdf');
    }

    public function showChart()
    {
        $users = User::selectRaw('YEAR(created_at) as year, COUNT(*) as count')
                ->groupBy('year')
                ->orderBy('year', 'asc')
                ->get();

        $years = $users->pluck('year');
        $counts = $users->pluck('count');

        return view('user.chart', compact('years', 'counts'));
    }


}
