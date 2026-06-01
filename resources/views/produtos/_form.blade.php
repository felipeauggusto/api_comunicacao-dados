{{-- Formulário reutilizável para criar e editar produto --}}
<div class="mb-3">
    <label for="nome" class="form-label fw-semibold">Nome <span class="text-danger">*</span></label>
    <input type="text"
           id="nome"
           name="nome"
           class="form-control @error('nome') is-invalid @enderror"
           value="{{ old('nome', $produto->nome ?? '') }}"
           maxlength="150"
           required>
    @error('nome')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="descricao" class="form-label fw-semibold">Descrição</label>
    <textarea id="descricao"
              name="descricao"
              class="form-control @error('descricao') is-invalid @enderror"
              rows="3"
              maxlength="1000"
              placeholder="Descrição opcional do produto...">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
    @error('descricao')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="preco" class="form-label fw-semibold">Preço (R$) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number"
                   id="preco"
                   name="preco"
                   class="form-control @error('preco') is-invalid @enderror"
                   value="{{ old('preco', $produto->preco ?? '') }}"
                   step="0.01"
                   min="0"
                   max="999999.99"
                   required>
            @error('preco')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <label for="estoque" class="form-label fw-semibold">Estoque <span class="text-danger">*</span></label>
        <input type="number"
               id="estoque"
               name="estoque"
               class="form-control @error('estoque') is-invalid @enderror"
               value="{{ old('estoque', $produto->estoque ?? 0) }}"
               min="0"
               required>
        @error('estoque')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="categoria" class="form-label fw-semibold">Categoria</label>
        <input type="text"
               id="categoria"
               name="categoria"
               class="form-control @error('categoria') is-invalid @enderror"
               value="{{ old('categoria', $produto->categoria ?? '') }}"
               maxlength="100"
               list="categorias-sugeridas">
        <datalist id="categorias-sugeridas">
            <option value="Lanche">
            <option value="Bebida">
            <option value="Combo">
            <option value="Sobremesa">
            <option value="Acompanhamento">
        </datalist>
        @error('categoria')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-4">
    <div class="form-check form-switch">
        <input class="form-check-input"
               type="checkbox"
               id="ativo"
               name="ativo"
               {{ old('ativo', ($produto->ativo ?? true) ? '1' : '') ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="ativo">Produto ativo</label>
    </div>
</div>
