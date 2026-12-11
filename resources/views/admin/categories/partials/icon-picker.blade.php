{{-- Pré-seleção de ícones Font Awesome (fas) — categorias admin --}}
@php
    $selectedIcon = trim((string) ($selectedIcon ?? '')) ?: 'fas fa-tag';
    $presetIcons = [
        ['class' => 'fas fa-video', 'label' => 'Vídeo / filmadora'],
        ['class' => 'fas fa-camera', 'label' => 'Câmera'],
        ['class' => 'fas fa-film', 'label' => 'Filme / claquete'],
        ['class' => 'fas fa-photo-video', 'label' => 'Foto e vídeo'],
        ['class' => 'fas fa-microphone', 'label' => 'Microfone'],
        ['class' => 'fas fa-microphone-alt', 'label' => 'Microfone (alt)'],
        ['class' => 'fas fa-headphones', 'label' => 'Fones / áudio'],
        ['class' => 'fas fa-volume-up', 'label' => 'Som / caixa'],
        ['class' => 'fas fa-sliders-h', 'label' => 'Mesa / mixagem'],
        ['class' => 'fas fa-broadcast-tower', 'label' => 'Transmissão / RF'],
        ['class' => 'fas fa-lightbulb', 'label' => 'Lâmpada / luz'],
        ['class' => 'fas fa-sun', 'label' => 'Iluminação'],
        ['class' => 'fas fa-adjust', 'label' => 'Contraste / luz'],
        ['class' => 'fas fa-layer-group', 'label' => 'Camadas / tripé'],
        ['class' => 'fas fa-border-all', 'label' => 'Grade / painel'],
        ['class' => 'fas fa-plug', 'label' => 'Cabos / conectores'],
        ['class' => 'fas fa-network-wired', 'label' => 'Rede / sinal'],
        ['class' => 'fas fa-battery-full', 'label' => 'Bateria'],
        ['class' => 'fas fa-bolt', 'label' => 'Energia'],
        ['class' => 'fas fa-memory', 'label' => 'Cartão / mídia'],
        ['class' => 'fas fa-hdd', 'label' => 'Armazenamento'],
        ['class' => 'fas fa-laptop', 'label' => 'Computador'],
        ['class' => 'fas fa-keyboard', 'label' => 'Controle / periférico'],
        ['class' => 'fas fa-toolbox', 'label' => 'Ferramentas'],
        ['class' => 'fas fa-wrench', 'label' => 'Manutenção'],
        ['class' => 'fas fa-box-open', 'label' => 'Caixa / kit'],
        ['class' => 'fas fa-cubes', 'label' => 'Peças / conjunto'],
        ['class' => 'fas fa-dolly', 'label' => 'Transporte'],
        ['class' => 'fas fa-truck', 'label' => 'Logística'],
        ['class' => 'fas fa-tag', 'label' => 'Etiqueta / geral'],
        ['class' => 'fas fa-folder', 'label' => 'Pasta'],
        ['class' => 'fas fa-music', 'label' => 'Música'],
    ];
@endphp

<div class="form-group sc-category-icon-picker-wrap">
    <label for="icon">Ícone da categoria</label>
    <p class="small text-muted mb-2">
        Toque em um ícone abaixo. Serve para listagens e menus — nada de decorar com nome de classe.
    </p>
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text" id="icon-preview">
                <i class="{{ $selectedIcon }}" aria-hidden="true"></i>
            </span>
        </div>
        <input type="text" name="icon" id="icon" autocomplete="off"
               class="form-control"
               value="{{ $selectedIcon }}"
               placeholder="fas fa-camera"
               aria-describedby="iconPickerHelp">
    </div>

    <div class="sc-category-icon-grid mb-2" role="group" aria-label="Ícones sugeridos">
        @foreach($presetIcons as $preset)
            @php $isActive = $preset['class'] === $selectedIcon; @endphp
            <button type="button"
                    class="btn btn-sm sc-category-icon-option {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}"
                    data-icon="{{ $preset['class'] }}"
                    title="{{ $preset['label'] }}"
                    aria-label="{{ $preset['label'] }}"
                    aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                <i class="{{ $preset['class'] }} fa-fw" aria-hidden="true"></i>
            </button>
        @endforeach
    </div>

    <p id="iconPickerHelp" class="small text-muted mb-1">
        <i class="fas fa-magic mr-1"></i>
        Avançado: se precisar de outro ícone da biblioteca Font Awesome, edite o campo acima (formato <code>fas fa-nome</code>).
    </p>
</div>

@once
@push('js')
<script>
(function () {
    function initCategoryIconPicker() {
        var root = document.querySelector('.sc-category-icon-picker-wrap');
        if (!root) return;
        var input = document.getElementById('icon');
        var preview = document.getElementById('icon-preview');
        if (!input || !preview) return;

        function updatePreview(className) {
            var cls = (className || '').trim() || 'fas fa-tag';
            preview.innerHTML = '<i class="' + cls + '" aria-hidden="true"></i>';
        }

        function syncButtons(selected) {
            var norm = (selected || '').trim();
            root.querySelectorAll('.sc-category-icon-option').forEach(function (btn) {
                var match = btn.getAttribute('data-icon') === norm;
                btn.classList.toggle('btn-primary', match);
                btn.classList.toggle('btn-outline-secondary', !match);
                btn.setAttribute('aria-pressed', match ? 'true' : 'false');
            });
        }

        root.querySelectorAll('.sc-category-icon-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var cls = btn.getAttribute('data-icon') || 'fas fa-tag';
                input.value = cls;
                updatePreview(cls);
                syncButtons(cls);
            });
        });

        input.addEventListener('input', function () {
            var v = (this.value || '').trim() || 'fas fa-tag';
            updatePreview(v);
            syncButtons(v);
        });

        syncButtons(input.value);
        updatePreview(input.value);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCategoryIconPicker);
    } else {
        initCategoryIconPicker();
    }
})();
</script>
@endpush
@endonce
