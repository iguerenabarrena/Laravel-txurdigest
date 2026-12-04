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
    <label for="teacher_id">Irakasleak</label>
    <select name="teacher_id" id="teacher_id" >
        <option value="">--Aukeratu irakasle bat--</option>
        @foreach ($teachers as $teacher )
            <option 
                value="{{ $teacher->id }}"
                @selected(old('teacher_id', $module->teacher_id ?? '') == $teacher->id) >
                {{$teacher->name}}
            </option>
        @endforeach
    </select>
    @error('teacher_id')
        <p class="error" role="alert">{{ $message }}</p>
    @enderror
</div>
