<style>
    /* Clean multi-select tag UI matching system reference design */
    .encore-multi-select + .select2-container {
        width: 100% !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple {
        background-color: #ffffff !important;
        border: 1px solid #d5d9de !important;
        border-radius: 5px !important;
        min-height: 40px !important;
        padding: 5px 10px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 4px 2px !important;
        cursor: text !important;
        box-shadow: none !important;
    }

    .encore-multi-select + .select2-container--default.select2-container--focus .select2-selection--multiple,
    .encore-multi-select + .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.12rem rgba(74, 144, 245, 0.15) !important;
        outline: none !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: inline-flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        width: auto !important;
        gap: 6px 4px !important;
        padding: 0 !important;
        margin: 0 !important;
        list-style: none !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__choice {
        position: static !important;
        float: none !important;
        display: inline-flex !important;
        align-items: center !important;
        background-color: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        margin: 0 10px 0 0 !important;
        padding: 2px 0 !important;
        color: #008989 !important;
        font-size: 13px !important;
        font-weight: 400 !important;
        line-height: 1.4 !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        position: static !important;
        float: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: transparent !important;
        border: none !important;
        border-right: 1px solid #c5cbd3 !important;
        border-radius: 0 !important;
        color: #9aa0a6 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        padding: 2px 8px 2px 4px !important;
        margin: 0 8px 0 0 !important;
        cursor: pointer !important;
        transition: color 0.15s ease;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover,
    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:focus {
        background-color: transparent !important;
        color: #dc3545 !important;
        outline: none !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
        padding: 0 !important;
        color: #008989 !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-search--inline {
        float: none !important;
        display: inline-flex !important;
        align-items: center !important;
        margin: 0 !important;
        flex: 1 1 80px !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
        margin: 0 !important;
        padding: 2px 4px !important;
        height: 24px !important;
        min-height: 24px !important;
        line-height: 20px !important;
        font-size: 13px !important;
        color: #333f48 !important;
        width: 100% !important;
        resize: none !important;
        font-family: inherit !important;
    }

    .encore-multi-select + .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field::placeholder {
        color: #9aa0a6 !important;
    }

    /* Dropdown panel styling */
    .encore-multi-select-dropdown.select2-dropdown {
        border: 1px solid #cfd4da !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
        background-color: #ffffff !important;
        overflow: hidden !important;
        margin-top: 2px;
    }

    .encore-multi-select-dropdown .select2-results__options {
        max-height: 240px !important;
    }

    .encore-multi-select-dropdown .select2-results__option {
        padding: 8px 14px !important;
        font-size: 13px !important;
        color: #212529 !important;
        background-color: #ffffff;
        line-height: 1.4 !important;
    }

    .encore-multi-select-dropdown .select2-results__option[aria-selected="true"],
    .encore-multi-select-dropdown .select2-results__option--selected {
        background-color: #dcdcdc !important;
        color: #1f2937 !important;
    }

    .encore-multi-select-dropdown .select2-results__option--highlighted[aria-selected],
    .encore-multi-select-dropdown .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #4a90f5 !important;
        color: #ffffff !important;
        font-weight: 500 !important;
    }
</style>
