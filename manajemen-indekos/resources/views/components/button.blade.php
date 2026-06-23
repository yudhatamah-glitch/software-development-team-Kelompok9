<!-- BUTTON -->
<div
    style="
        display:flex;
        gap:12px;
        margin-top:30px;
    "
>

    <!-- BATAL -->
    <a
        href="{{ route('admin.kamar.index') }}"
        style="
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:12px 26px;
            border-radius:12px;
            background:#f3f4f6;
            color:#4b5563;
            font-size:14px;
            font-weight:700;
            text-decoration:none;
            transition:.2s;
        "
        onmouseover="this.style.background='#e5e7eb'"
        onmouseout="this.style.background='#f3f4f6'"
    >
        Batal
    </a>


    <!-- SIMPAN -->
    <button
        type="submit"
        style="
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:12px 28px;
            background:linear-gradient(135deg,#6366f1,#818cf8);
            color:white;
            border:none;
            border-radius:12px;
            font-size:14px;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 4px 14px rgba(99,102,241,.3);
            transition:.2s;
        "
        onmouseover="this.style.opacity='0.9'"
        onmouseout="this.style.opacity='1'"
    >

        <svg
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            width="16"
            height="16">

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2.5"
                d="M5 13l4 4L19 7"/>

        </svg>

        Simpan Data

    </button>

</div>