<h1 class="h3 mb-3">Editar cliente</h1>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger">
        <?= validation_errors('<p class="mb-0">', '</p>') ?>
    </div>
<?php endif; ?>

<?= form_open('clientes/editar/' . $cliente->id, ['class' => 'bg-white p-4 rounded shadow-sm']) ?>

    <div class="mb-3">
        <?= form_label('Nombre', 'nombre', ['class' => 'form-label']) ?>
        <?= form_input([
            'name' => 'nombre',
            'id' => 'nombre',
            'class' => 'form-control',
            'value' => set_value('nombre', $cliente->nombre),
            'maxlength' => 100,
            'required' => 'required',
        ]) ?>
    </div>

    <div class="mb-3">
        <?= form_label('Dirección', 'direccion', ['class' => 'form-label']) ?>
        <?= form_input([
            'name' => 'direccion',
            'id' => 'direccion',
            'class' => 'form-control',
            'value' => set_value('direccion', $cliente->direccion),
            'maxlength' => 200,
            'required' => 'required',
        ]) ?>
    </div>

    <div class="mb-3">
        <?= form_label('Teléfono', 'telefono', ['class' => 'form-label']) ?>
        <?= form_input([
            'name' => 'telefono',
            'id' => 'telefono',
            'class' => 'form-control',
            'value' => set_value('telefono', $cliente->telefono),
            'maxlength' => 20,
            'required' => 'required',
        ]) ?>
    </div>

    <div class="mb-3">
        <?= form_label('Número de cuenta', 'numero_cuenta', ['class' => 'form-label']) ?>
        <?= form_input([
            'name' => 'numero_cuenta',
            'id' => 'numero_cuenta',
            'class' => 'form-control',
            'value' => set_value('numero_cuenta', $cliente->numero_cuenta),
            'maxlength' => 20,
            'required' => 'required',
        ]) ?>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="<?= base_url('clientes') ?>" class="btn btn-outline-secondary">Cancelar</a>

<?= form_close() ?>