<div
    style="
        margin-bottom:14px;
        position:relative;
        display:inline-block;
    "
>

    <svg
        fill="none"
        stroke="#9ca3af"
        viewBox="0 0 24 24"
        width="15"
        height="15"
        style="
            position:absolute;
            left:11px;
            top:50%;
            transform:translateY(-50%);
            pointer-events:none;
        "
    >
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"
        />
    </svg>

    <input
        type="text"
        id="searchInput"
        class="search-input"
        placeholder="{{ $placeholder }}"
        oninput="filterTabel()"
    >

</div>