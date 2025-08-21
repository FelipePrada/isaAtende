<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use \App\Models\User;
use PhpOffice\PhpWord\PhpWord;

class AdminController extends Controller {
    public function index(Request $request) {
        return view('admin.index');
    }

    public function generateSupplierLink(Request $request) {
        $request->validate([
            'type' => 'required|in:fornecedor,prestador'
        ]);

        $token = Str::random(40);
        $expiresAt = now()->addHours(24);

        Cache::put("registration_link_{$token}", [
            'type' => $request->type
        ], $expiresAt);

        $link = route('supplier.show', ['token' => $token]);

        return response()->json(['link' => $link]);
    }

    public function listUsers() {
        return view('admin.users');
    }

    public function apiUsers(Request $request) {
        $perPage = 10;
        $page = $request->get('page', 1);

        $query = User::with('profile')
            ->select('id', 'name', 'email', 'phone', 'cpf', 'cnpj', 'profile_id');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('cpf', 'like', "%{$search}%")
                    ->orWhere('cnpj', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $query->orderBy('name', 'asc');

        $paginated = $query->paginate($perPage);

        $users = $paginated->getCollection()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'cpf_cnpj' => $user->cpf ?? $user->cnpj ?? '-',
                'profile' => $user->profile?->name ?? 'Sem perfil',
            ];
        });

        return response()->json([
            'users' => $users,
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'total' => $paginated->total(),
        ]);
    }

    public function usersReport(Request $request) {
        $users = User::with('profile')
            ->select('id', 'name', 'email', 'phone', 'cpf', 'cnpj', 'profile_id')
            ->orderBy('name')
            ->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText(
            'Relatório de Usuários',
            ['bold' => true, 'size' => 16],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(1);

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 50,
        ]);

        $table->addRow();
        $table->addCell(500)->addText('ID');
        $table->addCell(2000)->addText('Nome');
        $table->addCell(2500)->addText('Email');
        $table->addCell(2000)->addText('Telefone');
        $table->addCell(2000)->addText('CPF/CNPJ');
        $table->addCell(1500)->addText('Perfil');

        foreach ($users as $user) {
            $table->addRow();
            $table->addCell(500)->addText($user->id);
            $table->addCell(2000)->addText($user->name);
            $table->addCell(2500)->addText($user->email);
            $table->addCell(2000)->addText($user->phone ?? '-');
            $table->addCell(2000)->addText($user->cpf ?? $user->cnpj ?? '-');
            $table->addCell(1500)->addText($user->profile?->name ?? 'Sem perfil');
        }

        $fileName = 'Relatorio_Usuarios_' . now()->format('Ymd_His') . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $phpWord->save($tempFile, 'Word2007');

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
