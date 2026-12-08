
<label for="return-condition-{{ $r->id }}"
       class="return-field-label">

    Return condition

</label>


<select id="return-condition-{{ $r->id }}"
        name="return_condition"
        class="return-field"
        aria-describedby="return-condition-help-{{ $r->id }}"
        onchange="this.form.elements.return_notes.required = this.value !== 'good'">

    <option value="good" @selected(old('return_condition', 'good') === 'good')>
        Good condition
    </option>

    <option value="damaged" @selected(old('return_condition') === 'damaged')>
        Damage found
    </option>

    <option value="missing_parts" @selected(old('return_condition') === 'missing_parts')>
        Parts missing
    </option>

</select>


<p id="return-condition-help-{{ $r->id }}"
   class="return-field-help">

    Select Good condition if all parts are present
    and no damage is found.

</p>

<label for="return-notes-{{ $r->id }}"
       class="return-field-label">

    Condition notes

</label>

<textarea id="return-notes-{{ $r->id }}"
          name="return_notes"
          rows="2"
          maxlength="2000"
          placeholder="Describe any issues..."
          aria-describedby="return-notes-help-{{ $r->id }}"
          class="return-field">{{ old('return_notes') }}</textarea>

<p id="return-notes-help-{{ $r->id }}"
   class="return-field-help">

    Required for damage or missing parts.

</p>
