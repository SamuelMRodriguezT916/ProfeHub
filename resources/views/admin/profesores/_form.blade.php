<div class="field">
    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre', $profesor->nombre) }}" required>
    @error('nombre')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="apellido">Apellido</label>
    <input id="apellido" name="apellido" type="text" maxlength="100" value="{{ old('apellido', $profesor->apellido) }}" required>
    @error('apellido')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="correo">Correo electrónico <span>(opcional)</span></label>
    <input id="correo" name="correo" type="email" maxlength="150" value="{{ old('correo', $profesor->correo) }}">
    @error('correo')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="departamento">Departamento <span>(opcional)</span></label>
    <input id="departamento" name="departamento" type="text" maxlength="120" value="{{ old('departamento', $profesor->departamento) }}">
    @error('departamento')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="titulo_academico">Título académico <span>(opcional)</span></label>
    <input id="titulo_academico" name="titulo_academico" type="text" maxlength="120" value="{{ old('titulo_academico', $profesor->titulo_academico) }}">
    @error('titulo_academico')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="oficina">Oficina <span>(opcional)</span></label>
    <input id="oficina" name="oficina" type="text" maxlength="60" value="{{ old('oficina', $profesor->oficina) }}">
    @error('oficina')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="field checkbox">
    <input type="hidden" name="activo" value="0">
    <input id="activo" name="activo" type="checkbox" value="1" @checked(old('activo', $profesor->activo))>
    <label for="activo">Profesor activo</label>
    @error('activo')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
