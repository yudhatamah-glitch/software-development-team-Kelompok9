<div>

    {{-- Label --}}
    <label class="field-label">
        {{ $label ?? 'Foto Kamar' }}
    </label>

    {{-- Input --}}
    <input
        type="file"
        id="{{ $inputId }}"
        name="foto[]"
        multiple
        accept="image/*"
        class="field-input"
    >

    <p style="font-size:11px;color:#9ca3af;margin-top:6px;">
        Bisa memilih beberapa foto sekaligus
    </p>


    


    {{-- Preview foto baru --}}
    <div
        id="{{ $previewId }}"
        class="flex flex-wrap gap-4 mt-5">

    </div>

</div>


<script>

const {{ $inputId }} =
    document.getElementById('{{ $inputId }}');

const {{ $previewId }} =
    document.getElementById('{{ $previewId }}');

let {{ $filesVar }} = [];


{{ $inputId }}.addEventListener('change', function(event)
{
    const files = Array.from(event.target.files);

    files.forEach(file =>
    {
        {{ $filesVar }}.push(file);
    });

    renderPreview{{ $unique }}();
});


function renderPreview{{ $unique }}()
{
    {{ $previewId }}.innerHTML = '';

    {{ $filesVar }}.forEach((file, index) =>
    {
        const reader = new FileReader();

        reader.onload = function(e)
        {
            const div = document.createElement('div');

            div.className = 'relative';

            div.innerHTML = `

                <img
                    src="${e.target.result}"
                    class="w-32 h-24 object-cover rounded-2xl border border-gray-200 shadow-sm">

                <button
                    type="button"
                    onclick="removeImage{{ $unique }}(${index})"
                    class="
                        absolute -top-2 -right-2
                        w-7 h-7 rounded-full
                        bg-red-500 text-white
                        shadow-lg hover:bg-red-600">

                    ✕

                </button>

            `;

            {{ $previewId }}.appendChild(div);
        };

        reader.readAsDataURL(file);

    });

    updateInput{{ $unique }}();
}


function removeImage{{ $unique }}(index)
{
    {{ $filesVar }}.splice(index, 1);

    renderPreview{{ $unique }}();
}


function updateInput{{ $unique }}()
{
    const dataTransfer = new DataTransfer();

    {{ $filesVar }}.forEach(file =>
    {
        dataTransfer.items.add(file);
    });

    {{ $inputId }}.files = dataTransfer.files;
}

</script>