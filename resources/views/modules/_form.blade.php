<div>
    <label for="name">Izen-abizenak</label>
    <input type="text" id="name" name="name" value="{{ old('name', $module->name ?? '') }}" required maxlength="100">
    @error('name')
    <p class="error" role="alert">{{ $message }}</p>
@enderror
</div>
<div>
    <label for="code">Kodigoa</label>
    <input type="text" id="code" name="code" value="{{ old('code', $module->code ?? '') }}" required maxlength="10">
    @error('code')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
<div>
    <label for="teachers">Irakasleak</label>
    <select name="teachers" id="teachers" >
        @foreach ($teachers as $teacher )
            <option selected="{{ old('teacher_id', $module->teacher_id ?? '') }}" value={{ $module->teacher_id }}>{{$teacher->name}}</option>
        @endforeach
    </select>
</div>
