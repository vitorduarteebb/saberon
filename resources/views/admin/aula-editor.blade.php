<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foundLesson['name'] ?? 'Novo conteúdo' }} - Saber ON</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body{margin:0;background:#0f0f0f;color:#fff;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif}
        .header{display:flex;justify-content:space-between;align-items:center;padding:1rem 2rem;border-bottom:1px solid #2a2a2a;background:#000}
        .logo{display:flex;align-items:center;gap:.5rem;text-decoration:none}
        .logo span:first-child{font-weight:800;font-size:1.25rem;color:#60a5fa}
        .badge{background:#3b82f6;padding:.2rem .5rem;border-radius:999px;font-size:.75rem}
        .actions{display:flex;gap:.5rem}
        .btn{border:1px solid #374151;background:#111;color:#e5e7eb;border-radius:999px;padding:.6rem 1rem;cursor:pointer;font-weight:600}
        .btn.primary{background:#ef2d5f;border-color:#ef2d5f}
        .btn.danger{border-color:#ef4444;color:#ef4444}
        .btn.ghost{background:#0f0f0f}
        .container{max-width:1200px;margin:2rem auto;padding:0 2rem}
        .crumbs{color:#9ca3af;margin-bottom:.75rem}
        .title{font-size:2rem;font-weight:800;margin:0 0 .25rem}
        .sub{color:#9ca3af;margin-bottom:1.25rem}
        .tabs{display:flex;gap:2rem;border-bottom:1px solid #2a2a2a;margin-bottom:1.25rem}
        .tab{background:none;border:none;color:#9ca3af;font-weight:600;padding:.75rem 0;cursor:pointer;position:relative}
        .tab.active{color:#3b82f6}
        .tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3b82f6}
        .grid{display:grid;grid-template-columns:2fr 1fr;gap:1rem}
        .card{background:#141414;border:1px solid #2a2a2a;border-radius:12px}
        .card-body{padding:1rem}
        .label{display:block;color:#cbd5e1;font-weight:600;margin-bottom:.5rem}
        .input,.textarea,.select{width:100%;background:#0f0f0f;border:1px solid #262626;border-radius:10px;color:#fff;padding:.9rem}
        .textarea{min-height:140px}
        .muted{color:#9ca3af;font-size:.8rem;margin-top:.5rem}
        .row{display:flex;gap:1rem;align-items:center}
        .right-actions{display:flex;gap:.5rem;justify-content:flex-end;margin-top:1rem}
        .alert{margin-bottom:1rem;border-radius:8px;padding:.75rem 1rem}
        .alert.success{background:#063;border:1px solid #0a4;color:#c8facc}
    </style>
</head>
<body>
    <header class="header">
        <a class="logo" href="{{ route('vitrines') }}"><span>Saber</span><span class="badge">ON</span></a>
        <div class="actions">
            <button class="btn primary">+ Novo Conteúdo</button>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif

        <div class="crumbs"><a href="{{ route('vitrines') }}" style="color:#9ca3af;text-decoration:none">&larr; Voltar para {{ $product['name'] ?? 'Produto' }}</a></div>
        <h1 class="title">{{ $foundLesson['name'] ?? 'Novo conteúdo' }}</h1>
        <div class="sub">{{ $product['name'] ?? '' }} | {{ ucfirst($foundLesson['type'] ?? 'Padrão') }}</div>

        <div class="row" style="justify-content:flex-end;margin-bottom:1rem;gap:.5rem">
            <button form="lessonForm" class="btn">Salvar Texto</button>
            <button class="btn ghost" onclick="saveAsDraft(event)">Rascunho</button>
            <form id="deleteForm" method="POST" action="{{ route('produto.aula.delete', [$product['id'] ?? 1, $foundLesson['id'] ?? 1]) }}">
                @csrf
                <input type="hidden" name="modulo_id" value="{{ $foundLesson['modulo_id'] ?? 1 }}">
                <button type="submit" class="btn danger" onclick="return confirm('Deletar esta aula?')">Deletar</button>
            </form>
        </div>

        <div class="tabs"><button class="tab active">Conteúdo</button></div>

        <form id="lessonForm" method="POST" action="{{ route('produto.aula.update', [$product['id'] ?? 1, $foundLesson['id'] ?? 1]) }}">
            @csrf
            <input type="hidden" name="modulo_id" value="{{ $foundLesson['modulo_id'] ?? 1 }}">
            <div class="grid">
                <div class="card">
                    <div class="card-body">
                        <label class="label">Título</label>
                        <input class="input" name="name" value="{{ $foundLesson['name'] ?? 'Novo conteúdo' }}">
                    </div>
                    <div class="card-body">
                        <label class="label">Mídia URL</label>
                        <input class="input" name="media_url" placeholder="Insira o link completo com https://" value="{{ $foundLesson['media_url'] ?? '' }}">
                        <div class="muted">Compatível com: Ádilo, Builderall, Bunny, Dyntube, Eplay, Gumlet, HostVSL, Hotmart, Instagram, JWPlayer, KillerPlayer, Loom, PandaVideo, SafeVideo, ScreencastMatic, SmartPlayer, Spotify, Spotlight, Strapcast, Streamyard, Ted, VTurb, Vadoo, VdoCipher, Videofront, Vidyard, Vimeo, Voomly, Wistia e Youtube</div>
                    </div>
                    <div class="card-body">
                        <label class="label">Conteúdo</label>
                        <textarea class="textarea" name="content">{{ $foundLesson['content'] ?? '' }}</textarea>
                    </div>
                </div>
                <div>
                    <div class="card">
                        <div class="card-body">
                            <label class="label">Formato</label>
                            <select class="select" name="type">
                                <option value="padrao" {{ ($foundLesson['type']??'')=='padrao'?'selected':'' }}>Padrão</option>
                                <option value="video" {{ ($foundLesson['type']??'')=='video'?'selected':'' }}>Vídeo</option>
                                <option value="live" {{ ($foundLesson['type']??'')=='live'?'selected':'' }}>Live - Youtube</option>
                            </select>
                        </div>
                        <div class="card-body">
                            <label class="label">Resumo</label>
                            <textarea class="textarea" name="summary">{{ $foundLesson['summary'] ?? '' }}</textarea>
                        </div>
                        <div class="card-body">
                            <label class="label">Status</label>
                            <select class="select" name="status" id="statusSelect">
                                <option value="draft" {{ ($foundLesson['status']??'')=='draft'?'selected':'' }}>Rascunho</option>
                                <option value="published" {{ ($foundLesson['status']??'')=='published'?'selected':'' }}>Publicado</option>
                            </select>
                        </div>
                        <div class="card-body">
                            <label class="label">Miniatura</label>
                            @if(!empty($foundLesson['miniatura_url']))
                                <div style="margin-bottom:.5rem"><img src="{{ $foundLesson['miniatura_url'] }}" alt="Miniatura" style="max-width:100%;border-radius:10px;border:1px solid #262626"></div>
                            @endif
                            <form method="POST" action="{{ route('produto.aula.thumbnail', [$product['id']??1, $foundLesson['id']??1]) }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="modulo_id" value="{{ $foundLesson['modulo_id'] ?? 1 }}">
                                <input class="input" type="file" name="thumbnail" accept="image/*" required>
                                <div class="right-actions">
                                    <button class="btn" type="submit">Enviar</button>
                                </div>
                            </form>
                        </div>
                        <div class="right-actions">
                            <button class="btn ghost" type="button">Pré-visualizar</button>
                            <button class="btn" type="submit" form="lessonForm">Salvar Texto</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
<script>
function saveAsDraft(e){
    e.preventDefault();
    const status=document.getElementById('statusSelect');
    if(status){ status.value='draft'; }
    document.getElementById('lessonForm').submit();
}
</script>
</body>
</html>
