<div>

    {{-- LABEL --}}
    <label class="field-label">
        Barang Kamar
    </label>

    {{-- INPUT + BUTTON --}}
    <div class="flex gap-3">

        <button
            type="button"
            id="btnTambahBarang"
            style="
                width:46px;
                border-radius:12px;
                background:linear-gradient(135deg,#6366f1,#818cf8);
                color:white;
                font-weight:700;
                box-shadow:0 4px 12px rgba(99,102,241,.25);
            "
        >
            +
        </button>

        <input
            type="text"
            id="barangInput"
            autocomplete="off"
            placeholder="Contoh : Kasur"
            class="field-input">

    </div>

    <p style="font-size:11px;color:#9ca3af;margin-top:6px;">
        Tekan tombol + atau tekan Enter untuk menambahkan barang
    </p>

    {{-- TAG BARANG --}}
    <div
        id="barangContainer"
        class="flex flex-wrap gap-3 mt-5">

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function()
{
    const barangInput =
        document.getElementById('barangInput');

    const barangContainer =
        document.getElementById('barangContainer');

    const btnTambahBarang =
        document.getElementById('btnTambahBarang');


    // DATA AWAL SAAT EDIT
    let barangList = [

        @if(isset($kamar))

            @foreach($kamar->barang as $barang)

                "{{ $barang->nama_barang }}",

            @endforeach

        @endif

    ];


    renderBarang();


    // TAMBAH BARANG
    btnTambahBarang.addEventListener('click', function()
    {
        const value =
            barangInput.value.trim();

        if (value === '')
        {
            return;
        }

        barangList.push(value);

        barangInput.value = '';

        renderBarang();
    });


    // ENTER JUGA BISA
    barangInput.addEventListener('keypress', function(e)
    {
        if (e.key === 'Enter')
        {
            e.preventDefault();

            btnTambahBarang.click();
        }
    });


    // RENDER TAG
    function renderBarang()
    {
        barangContainer.innerHTML = '';

        barangList.forEach((barang, index) =>
        {
            const div =
                document.createElement('div');

            div.className =
                'flex items-center gap-2 px-4 py-2 rounded-full';

            div.style.background =
                'rgba(99,102,241,.1)';

            div.style.color =
                '#4f46e5';

            div.style.fontSize =
                '13px';

            div.style.fontWeight =
                '600';


            div.innerHTML = `

                <span>
                    ${barang}
                </span>

                <button
                    type="button"
                    class="font-bold text-red-500"
                    data-index="${index}">

                    ✕

                </button>

                <input
                    type="hidden"
                    name="barang[]"
                    value="${barang}">

            `;

            barangContainer.appendChild(div);
        });


        // HAPUS BARANG
        document
            .querySelectorAll('[data-index]')
            .forEach(button =>
        {
            button.addEventListener('click', function()
            {
                const index =
                    this.dataset.index;

                barangList.splice(index, 1);

                renderBarang();
            });
        });
    }

});

</script>