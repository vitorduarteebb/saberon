<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VitrinesController extends Controller
{
    /**
     * Show vitrines page
     */
    public function index()
    {
        // Carregar vitrines do banco MySQL
        $vitrinesFromDb = DB::table('vitrines')
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Carregar produtos de cada vitrine
        $vitrines = [];
        foreach ($vitrinesFromDb as $vitrine) {
            $products = DB::table('vitrine_produtos')
                ->where('vitrine_id', $vitrine->id)
                ->orderBy('position', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();

            // Converter produtos para array associativo
            $productsArray = [];
            foreach ($products as $product) {
                $productsArray[] = [
                    'id' => $product->id,
                    'name' => $product->produto_nome,
                    'type' => $product->produto_tipo ?? 'Produto',
                    'content_count' => $product->conteudos_count ?? 0,
                    'status' => $product->status,
                    'miniatura_url' => $product->miniatura_url ?? null
                ];
            }

            $vitrines[] = [
                'id' => $vitrine->id,
                'name' => $vitrine->name,
                'status' => $vitrine->status,
                'products' => $productsArray
            ];
        }

        return view('admin.vitrines', compact('vitrines'));
    }

    /**
     * Store a new vitrine
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        // Salvar direto no banco MySQL
        $vitrineId = DB::table('vitrines')->insertGetId([
            'name' => $request->nome,
            'status' => 'draft',
            'position' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return redirect()->route('vitrines')->with('success', 'Vitrine "' . $request->nome . '" criada com sucesso!');
    }

    /**
     * Store a new product in a vitrine
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'vitrine_id' => 'required|integer',
            'produto_nome' => 'required|string|max:255',
        ]);

        // Verificar se a vitrine existe no banco
        $vitrine = DB::table('vitrines')->where('id', $request->vitrine_id)->first();
        
        if ($vitrine) {
            // Salvar produto direto no banco MySQL
            $productId = DB::table('vitrine_produtos')->insertGetId([
                'vitrine_id' => $request->vitrine_id,
                'produto_nome' => $request->produto_nome,
                'produto_tipo' => 'Produto',
                'conteudos_count' => 0,
                'status' => 'published',
                'position' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return redirect()->route('vitrines')->with('success', 'Produto "' . $request->produto_nome . '" adicionado com sucesso!');
        }

        return redirect()->route('vitrines')->with('error', 'Vitrine não encontrada!');
    }

    /**
     * Show product details
     */
    public function showProduct($id)
    {
        // Carregar produto do banco MySQL
        $productFromDb = DB::table('vitrine_produtos')
            ->where('id', $id)
            ->first();

        if ($productFromDb) {
            // Converter para array associativo com todas as configurações
            $product = [
                'id' => $productFromDb->id,
                'produto_nome' => $productFromDb->produto_nome,
                'produto_titulo' => $productFromDb->produto_titulo ?? $productFromDb->produto_nome,
                'formato' => $productFromDb->formato ?? 'serie',
                'produto_gratis' => (bool) $productFromDb->produto_gratis,
                'regra_liberacao' => $productFromDb->regra_liberacao ?? 'turma-padrao',
                'tempo_acesso' => $productFromDb->tempo_acesso ?? 'vitalicio',
                'publicar_tudo' => (bool) $productFromDb->publicar_tudo,
                        'url_oferta' => $productFromDb->url_oferta ?? '',
                        'entrega_esperada' => $productFromDb->entrega_esperada ?? '',
                        'cor_destaque' => $productFromDb->cor_destaque ?? '#ec4899',
                        'configuracoes_exibicao' => $productFromDb->configuracoes_exibicao ? json_decode($productFromDb->configuracoes_exibicao, true) : null,
                        'certificado_ativo' => (bool) $productFromDb->certificado_ativo,
                'name' => $productFromDb->produto_nome,
                'type' => $productFromDb->produto_tipo ?? 'Produto',
                'content_count' => $productFromDb->conteudos_count ?? 0,
                'price_type' => $productFromDb->produto_gratis ? 'Grátis' : 'Pago',
                'status' => $productFromDb->status ?? 'draft',
                'miniatura_url' => $productFromDb->miniatura_url ?? null
            ];
        } else {
            // Fallback se produto não encontrado
            $product = [
                'id' => (int)$id,
                'produto_nome' => 'Produto',
                'produto_titulo' => 'Produto',
                'formato' => 'serie',
                'produto_gratis' => false,
                'regra_liberacao' => 'turma-padrao',
                'tempo_acesso' => 'vitalicio',
                'publicar_tudo' => false,
                        'url_oferta' => '',
                        'entrega_esperada' => '',
                        'cor_destaque' => '#ec4899',
                        'configuracoes_exibicao' => null,
                        'certificado_ativo' => false,
                'name' => 'Produto',
                'type' => 'Produto',
                'content_count' => 0,
                'price_type' => 'Grátis',
                'status' => 'published',
            ];
        }

        // Carregar módulos armazenados na sessão (mantendo compatibilidade)
        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];
        $product['modules'] = $productModules;

        // Carregar aulas de cada módulo
        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$id] ?? [];
        foreach ($product['modules'] as $index => $module) {
            $moduleId = $module['id'] ?? null;
            $lessons = $moduleId ? ($lessonsByModule[$moduleId] ?? []) : [];

            // Migrar miniaturas antigas de /storage para /uploads, se necessário
            $changed = false;
            foreach ($lessons as &$lesson) {
                $url = $lesson['miniatura_url'] ?? null;
                if (is_string($url) && str_starts_with($url, '/storage/lesson_thumbs/')) {
                    $filename = basename($url);
                    $storageFile = storage_path('app/public/lesson_thumbs/'.$filename);
                    $publicDir = public_path('uploads/lesson_thumbs');
                    $publicFile = $publicDir.DIRECTORY_SEPARATOR.$filename;
                    if (is_file($storageFile)) {
                        if (!is_dir($publicDir)) { @mkdir($publicDir, 0755, true); }
                        if (!is_file($publicFile)) { @copy($storageFile, $publicFile); }
                        $lesson['miniatura_url'] = '/uploads/lesson_thumbs/'.$filename;
                        $changed = true;
                    }
                }
            }
            if ($changed) {
                $lessonsByModule[$moduleId] = $lessons;
                $all = session('product_lessons', []);
                $all[$id] = $lessonsByModule;
                session(['product_lessons' => $all]);
            }

            $product['modules'][$index]['lessons'] = $lessons;
        }

        return view('admin.produto-detalhes', compact('product'));
    }

    /**
     * Store a new module for a product
     */
    public function storeModule(Request $request, $id)
    {
        $request->validate([
            'module_type' => 'required|string|max:50',
            'module_name' => 'nullable|string|max:255',
        ]);

        // Nome padrão se não vier preenchido
        $moduleName = $request->filled('module_name')
            ? $request->module_name
            : ucfirst($request->module_type) . ' ' . now()->format('Y-m-d H:i');

        // Buscar módulos existentes deste produto na sessão
        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];

        // Gerar ID incremental simples
        $nextId = 1;
        foreach ($productModules as $m) {
            if (($m['id'] ?? 0) >= $nextId) {
                $nextId = $m['id'] + 1;
            }
        }

        $newModule = [
            'id' => $nextId,
            'name' => $moduleName,
            'type' => $request->module_type,
            'status' => 'draft',
        ];

        $productModules[] = $newModule;
        $modulesByProduct[$id] = $productModules;
        session(['product_modules' => $modulesByProduct]);

        return redirect()->route('produto.detalhes', ['id' => $id])
            ->with('success', "Seção '{$moduleName}' criada com sucesso!");
    }

    /**
     * Store a new lesson within a module
     */
    public function storeLesson(Request $request, $id)
    {
        $request->validate([
            'modulo_id' => 'required|integer',
            'lesson_name' => 'required|string|max:255',
            'lesson_type' => 'required|string|max:50',
            'lesson_status' => 'nullable|string|max:50',
        ]);

        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];

        // Mapear aulas por módulo na sessão
        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$id] ?? [];
        $moduleLessons = $lessonsByModule[$request->modulo_id] ?? [];

        // Gerar id incremental
        $nextId = 1;
        foreach ($moduleLessons as $lesson) {
            if (($lesson['id'] ?? 0) >= $nextId) {
                $nextId = $lesson['id'] + 1;
            }
        }

        $newLesson = [
            'id' => $nextId,
            'modulo_id' => (int) $request->modulo_id,
            'name' => $request->lesson_name,
            'type' => $request->lesson_type,
            'status' => $request->lesson_status ?: 'draft',
            'number' => count($moduleLessons) + 1,
            'views' => 0,
            'likes' => 0,
            'dislikes' => 0,
        ];

        $moduleLessons[] = $newLesson;
        $lessonsByModule[$request->modulo_id] = $moduleLessons;
        $lessonsByProduct[$id] = $lessonsByModule;
        session(['product_lessons' => $lessonsByProduct]);

        // Redirecionar direto para o editor da nova aula
        return redirect()->route('produto.aula.editor', ['productId' => $id, 'lessonId' => $nextId])
            ->with('success', "Aula '{$request->lesson_name}' criada com sucesso!");
    }

    /** Update module name/status */
    public function updateModule(Request $request, $id)
    {
        $request->validate([
            'module_id' => 'required|integer',
            'name' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
        ]);

        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];
        foreach ($productModules as &$module) {
            if (($module['id'] ?? 0) == (int) $request->module_id) {
                if ($request->filled('name')) $module['name'] = $request->name;
                if ($request->filled('status')) $module['status'] = $request->status;
                break;
            }
        }
        $modulesByProduct[$id] = $productModules;
        session(['product_modules' => $modulesByProduct]);
        return redirect()->route('produto.detalhes', ['id' => $id])->with('success', 'Módulo atualizado!');
    }

    /** Duplicate module (shallow copy) */
    public function duplicateModule(Request $request, $id)
    {
        $request->validate(['module_id' => 'required|integer']);
        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];

        $toDuplicate = null;
        foreach ($productModules as $m) if (($m['id'] ?? 0) == (int)$request->module_id) $toDuplicate = $m;
        if ($toDuplicate === null) return redirect()->route('produto.detalhes', ['id' => $id])->with('error', 'Módulo não encontrado.');

        $nextId = 1;
        foreach ($productModules as $m) if (($m['id'] ?? 0) >= $nextId) $nextId = $m['id'] + 1;
        $toDuplicate['id'] = $nextId;
        $toDuplicate['name'] = ($toDuplicate['name'] ?? 'Módulo') . ' (cópia)';
        $productModules[] = $toDuplicate;

        // Duplicar aulas deste módulo
        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$id] ?? [];
        $sourceLessons = $lessonsByModule[$request->module_id] ?? [];
        if (!empty($sourceLessons)) {
            $dupLessons = [];
            $n = 1;
            foreach ($sourceLessons as $lesson) {
                $dupLessons[] = [
                    'id' => $n++, 'modulo_id' => $nextId,
                    'name' => ($lesson['name'] ?? 'Aula').' (cópia)',
                    'type' => $lesson['type'] ?? 'padrao','status' => $lesson['status'] ?? 'draft',
                    'number' => $n-1,'views' => 0,'likes' => 0,'dislikes' => 0,
                ];
            }
            $lessonsByModule[$nextId] = $dupLessons;
            $lessonsByProduct[$id] = $lessonsByModule;
            session(['product_lessons' => $lessonsByProduct]);
        }

        $modulesByProduct[$id] = $productModules;
        session(['product_modules' => $modulesByProduct]);
        return redirect()->route('produto.detalhes', ['id' => $id])->with('success', 'Módulo duplicado!');
    }

    /** Move module to another product (simulado) */
    public function moveModule(Request $request, $id)
    {
        $request->validate(['module_id' => 'required|integer','target_product_id' => 'required|integer']);
        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];
        $moved = null; $remaining = [];
        foreach ($productModules as $m) {
            if (($m['id'] ?? 0) == (int)$request->module_id) $moved = $m; else $remaining[] = $m;
        }
        if ($moved === null) return redirect()->route('produto.detalhes', ['id' => $id])->with('error', 'Módulo não encontrado.');

        $modulesByProduct[$id] = $remaining;
        $targetModules = $modulesByProduct[$request->target_product_id] ?? [];
        $nextId = 1; foreach ($targetModules as $tm) if (($tm['id'] ?? 0) >= $nextId) $nextId = $tm['id'] + 1;
        $moved['id'] = $nextId;
        $targetModules[] = $moved;
        $modulesByProduct[$request->target_product_id] = $targetModules;
        session(['product_modules' => $modulesByProduct]);
        return redirect()->route('produto.detalhes', ['id' => $id])->with('success', 'Módulo movido!');
    }

    /** Delete module */
    public function deleteModule(Request $request, $id)
    {
        $request->validate(['module_id' => 'required|integer']);
        $modulesByProduct = session('product_modules', []);
        $productModules = $modulesByProduct[$id] ?? [];
        $remaining = [];
        foreach ($productModules as $m) if (($m['id'] ?? 0) != (int)$request->module_id) $remaining[] = $m;
        $modulesByProduct[$id] = $remaining;
        session(['product_modules' => $modulesByProduct]);

        // Remover aulas do módulo
        $lessonsByProduct = session('product_lessons', []);
        if (isset($lessonsByProduct[$id][$request->module_id])) {
            unset($lessonsByProduct[$id][$request->module_id]);
            session(['product_lessons' => $lessonsByProduct]);
        }
        return redirect()->route('produto.detalhes', ['id' => $id])->with('success', 'Módulo deletado!');
    }

    /** Show lesson editor */
    public function showLessonEditor($productId, $lessonId)
    {
        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$productId] ?? [];
        $foundLesson = null;
        foreach ($lessonsByModule as $moduleLessons) {
            foreach ($moduleLessons as $lesson) {
                if (($lesson['id'] ?? 0) == (int)$lessonId) { $foundLesson = $lesson; break; }
            }
            if ($foundLesson) break;
        }
        if (!$foundLesson) {
            $foundLesson = [ 'id' => (int)$lessonId, 'name' => 'Novo conteúdo', 'type' => 'padrao', 'status' => 'draft', 'summary' => '', 'media_url' => '', 'content' => '' ];
        }
        $product = [ 'id' => (int)$productId, 'name' => 'Bônus Vendas' ];
        return view('admin.aula-editor', compact('product', 'foundLesson'));
    }

    /** Update lesson fields */
    public function updateLesson(Request $request, $productId, $lessonId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
            'status' => 'required|string|max:50',
            'media_url' => 'nullable|string',
            'summary' => 'nullable|string',
            'content' => 'nullable|string',
            'modulo_id' => 'required|integer',
        ]);

        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$productId] ?? [];
        $moduleLessons = $lessonsByModule[$request->modulo_id] ?? [];
        $updated = false;
        foreach ($moduleLessons as &$l) {
            if (($l['id'] ?? 0) == (int)$lessonId) {
                $l['name'] = $request->name;
                $l['type'] = $request->type;
                $l['status'] = $request->status;
                $l['media_url'] = $request->media_url;
                $l['summary'] = $request->summary;
                $l['content'] = $request->content;
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            $moduleLessons[] = [
                'id' => (int)$lessonId,
                'modulo_id' => (int)$request->modulo_id,
                'name' => $request->name,
                'type' => $request->type,
                'status' => $request->status,
                'media_url' => $request->media_url,
                'summary' => $request->summary,
                'content' => $request->content,
                'number' => count($moduleLessons) + 1,
                'views' => 0, 'likes' => 0, 'dislikes' => 0,
            ];
        }
        $lessonsByModule[$request->modulo_id] = $moduleLessons;
        $lessonsByProduct[$productId] = $lessonsByModule;
        session(['product_lessons' => $lessonsByProduct]);

        return redirect()->route('produto.detalhes', ['id' => $productId])
            ->with('success', 'Aula salva com sucesso!');
    }

    /** Upload thumbnail for a lesson */
    public function uploadLessonThumbnail(Request $request, $productId, $lessonId)
    {
        $request->validate([
            'thumbnail' => 'required|image|max:2048',
            'modulo_id' => 'required|integer',
        ]);

        // Tentar armazenar com disk public; se houver problema de symlink no Windows/OneDrive,
        // salvar também em public/uploads como fallback e usar essa URL
        $uploadedFile = $request->file('thumbnail');
        $filename = uniqid().'.'.$uploadedFile->getClientOriginalExtension();

        // Forçar sempre salvar uma cópia acessível via public/uploads/lesson_thumbs
        $destDir = public_path('uploads/lesson_thumbs');
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }
        // Mover/copy robusto
        $movedPath = $destDir.DIRECTORY_SEPARATOR.$filename;
        try {
            $uploadedFile->move($destDir, $filename);
        } catch (\Throwable $e) {
            @copy($uploadedFile->getRealPath(), $movedPath);
        }
        $publicUrl = '/uploads/lesson_thumbs/'.$filename;

        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$productId] ?? [];
        $updated = false;
        // Tentar atualizar no módulo informado
        if (isset($lessonsByModule[$request->modulo_id])) {
            foreach ($lessonsByModule[$request->modulo_id] as &$l) {
                if (($l['id'] ?? 0) == (int)$lessonId) {
                    $l['miniatura_url'] = $publicUrl;
                    $updated = true;
                    break;
                }
            }
        }
        // Fallback: procurar a aula em todos os módulos
        if (!$updated) {
            foreach ($lessonsByModule as $mId => &$moduleLessons) {
                foreach ($moduleLessons as &$l) {
                    if (($l['id'] ?? 0) == (int)$lessonId) {
                        $l['miniatura_url'] = $publicUrl;
                        $updated = true;
                        break 2;
                    }
                }
            }
        }
        $lessonsByProduct[$productId] = $lessonsByModule;
        session(['product_lessons' => $lessonsByProduct]);

        return redirect()->route('produto.aula.editor', ['productId' => $productId, 'lessonId' => $lessonId])
            ->with('success', 'Miniatura enviada!');
    }

    /** Delete lesson */
    public function deleteLesson(Request $request, $productId, $lessonId)
    {
        $request->validate(['modulo_id' => 'required|integer']);
        $lessonsByProduct = session('product_lessons', []);
        $lessonsByModule = $lessonsByProduct[$productId] ?? [];
        if (isset($lessonsByModule[$request->modulo_id])) {
            $remaining = [];
            foreach ($lessonsByModule[$request->modulo_id] as $l) {
                if (($l['id'] ?? 0) != (int)$lessonId) $remaining[] = $l;
            }
            $lessonsByModule[$request->modulo_id] = $remaining;
            $lessonsByProduct[$productId] = $lessonsByModule;
            session(['product_lessons' => $lessonsByProduct]);
        }
        return redirect()->route('produto.detalhes', ['id' => $productId])
            ->with('success', 'Aula deletada!');
    }

    /** Update vitrine status */
    public function updateVitrineStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        
        // Atualizar no banco MySQL
        DB::table('vitrines')
            ->where('id', $id)
            ->update(['status' => $request->status, 'updated_at' => now()]);
        
        return back()->with('success', 'Status da vitrine atualizado!');
    }

    /** Update product status */
    public function updateProductStatus(Request $request, $productId)
    {
        $request->validate(['status' => 'required|string']);
        
        // Atualizar no banco MySQL
        DB::table('vitrine_produtos')
            ->where('id', $productId)
            ->update(['status' => $request->status, 'updated_at' => now()]);
        
        return back()->with('success', 'Status do produto atualizado!');
    }
}
