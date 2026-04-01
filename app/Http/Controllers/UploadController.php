<?php

namespace App\Http\Controllers;

use App\Models\ArquivoUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Controlador de Uploads de Arquivos
 * Gerencia o upload e listagem de extratos bancários e relatórios fiscais.
 */
class UploadController extends Controller
{
    /**
     * Lista os arquivos enviados pelo usuário.
     */
    public function index()
    {
        $arquivos = ArquivoUpload::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('uploads.index', compact('arquivos'));
    }

    /**
     * Exibe o formulário de upload de arquivos.
     */
    public function create()
    {
        return view('uploads.create');
    }

    /**
     * Processa o upload do arquivo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'arquivo' => 'required|file|mimes:csv,pdf,ofx,xlsx,xls|max:10240',
            'tipo'    => 'required|in:extrato,relatorio_fiscal,outro',
        ], [
            'arquivo.required' => 'Selecione um arquivo para enviar.',
            'arquivo.mimes'    => 'Formatos permitidos: CSV, PDF, OFX, XLSX, XLS.',
            'arquivo.max'      => 'O arquivo não pode ultrapassar 10MB.',
            'tipo.required'    => 'Selecione o tipo do arquivo.',
        ]);

        $file = $request->file('arquivo');
        $nomeOriginal = $file->getClientOriginalName();
        $extensao = $file->getClientOriginalExtension();
        $tamanho = $file->getSize();

        // Armazena no storage local (pasta uploads)
        $caminho = $file->store('uploads', 'local');

        ArquivoUpload::create([
            'user_id'      => Auth::id(),
            'nome_arquivo' => $nomeOriginal,
            'tipo'         => $request->tipo,
            'caminho'      => $caminho,
            'extensao'     => $extensao,
            'tamanho'      => $tamanho,
        ]);

        return redirect()->route('uploads.index')
            ->with('success', 'Arquivo enviado com sucesso!');
    }

    /**
     * Remove um arquivo enviado.
     */
    public function destroy(ArquivoUpload $arquivoUpload)
    {
        // Verifica se o arquivo pertence ao usuário autenticado
        if ($arquivoUpload->user_id !== Auth::id()) {
            abort(403, 'Ação não autorizada.');
        }

        // Remove o arquivo do storage
        Storage::disk('local')->delete($arquivoUpload->caminho);

        $arquivoUpload->delete();

        return redirect()->route('uploads.index')
            ->with('success', 'Arquivo excluído com sucesso!');
    }
}
