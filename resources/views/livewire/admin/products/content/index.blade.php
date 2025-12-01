<div>
    <div class="field col-span-2">
        <label for="short_description"> توضیحات کوتاه محصول : <span>{{$product->name}}</span></label>
        <textarea id="short-desc" wire:model.defer="short_description"
                  placeholder="چند خط توضیح مختصر درباره محصول..."
                  oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
        @error('short_description')
        <span wire:loading.remove id="mas-red-M-S">{{ $message }}</span>
        @enderror


    </div>
    <script>

        document.querySelectorAll("textarea").forEach(el => {
            el.addEventListener("input", () => {
                el.style.height = "auto";
                el.style.height = el.scrollHeight + "px";
            });
        });


    </script>


    <style>
        /* --- تم دارک قرمز فول آپشن --- */
        textarea {
            resize: none;
            overflow: hidden;
        }

        .ck.ck-editor {
            border: 1px solid #444 !important;
            border-radius: 12px !important;
            background: #121212 !important;
            transition: all 0.3s ease;
        }

        .ck.ck-editor:hover {
            border-color: #f87171 !important;
            box-shadow: 0 6px 15px rgba(248, 113, 113, 0.4);
        }

        .ck.ck-toolbar {
            background: #1f1f1f !important;
            border-bottom: 1px solid #333 !important;
            border-radius: 12px 12px 0 0 !important;
            padding: 6px !important;
        }

        .ck.ck-toolbar .ck-button {
            border-radius: 6px !important;
            margin: 0 2px !important;
            color: #ddd !important;
            transition: 0.2s;
        }

        .ck.ck-toolbar .ck-button:hover {
            background: #2d2d2d !important;
            color: #f87171 !important;
        }

        .ck.ck-content {
            min-height: 400px !important;
            padding: 18px !important;
            font-size: 15px !important;
            line-height: 1.8 !important;
            background: #181818 !important;
            color: #f1f1f1 !important;
            border-radius: 0 0 12px 12px !important;
            scrollbar-width: thin;
            scrollbar-color: #f87171 #111;
        }

        .ck.ck-content::-webkit-scrollbar {
            width: 8px;
        }

        .ck.ck-content::-webkit-scrollbar-thumb {
            background: #f87171;
            border-radius: 6px;
        }

        .ck-focused {
            border-color: #f87171 !important;
            box-shadow: 0 0 0 4px rgba(248, 113, 113, 0.25) !important;
        }

        .btn-save {
            background: linear-gradient(90deg, #f87171, #dc2626);
            color: #fff;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 3px 10px rgba(248, 113, 113, 0.4);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(248, 113, 113, 0.6);
        }
        .ck.ck-content {
            direction: rtl !important;
            text-align: right !important;
        }
        .ck.ck-editor, .ck.ck-toolbar, .ck.ck-editor__main {
            direction: rtl !important;
            text-align: right !important;
        }



    </style>

    <div class="row mb-4">
        <div class="col-sm-12">

            <div class="editor-wrapper">
                توضیحات تخصصی محصول : <span>{{$product->name}}</span>
            </div>

            <style>


                .editor-wrapper {
                    margin-bottom: 10px;
                    padding: 10px;
                    border-radius: 12px;
                    font-size: 15px;
                    font-weight: bold;
                    background: #1a1a1a;
                    color: transparent;
                    background-image: linear-gradient(90deg, #ff5858, #ff8c8c, #ff5858);
                    background-clip: text;
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    text-shadow: 0 0 8px rgba(255, 90, 90, 0.3);
                    transition: all 0.3s ease;
                }


            </style>


            <textarea id="long_description" class="form-control"></textarea>
        </div>
    </div>

    <br>
    <button type="button" class="btn-save" onclick="saveEditorContent()">ذخیره تغییرات</button>



    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/super-build/ckeditor.js"></script>

    <script>





        document.addEventListener("DOMContentLoaded", function () {
            CKEDITOR.ClassicEditor
                .create(document.querySelector('#long_description'), {
                    ckfinder: {
                        uploadUrl: '{{ route("ProductsUpload", ["p_code" => $product->p_code]) }}?_token={{ csrf_token() }}',
                        withCredentials: true,

                        language: {
                            content: 'fa',
                            ui: 'fa'
                        },
                        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}


                    },
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'fontColor', 'fontBackgroundColor', 'fontSize', 'fontFamily', '|',
                            'highlight', 'removeFormat', '|',
                            'link', 'blockQuote', 'code', 'codeBlock', 'insertTable', 'mediaEmbed', '|',
                            'alignment', 'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                            'undo', 'redo', '|',
                            'horizontalLine', 'specialCharacters', 'subscript', 'superscript', '|',
                            'imageUpload', 'imageInsert', '|',
                            'findAndReplace', 'sourceEditing', 'htmlEmbed'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    image: {
                        resizeUnit: '%',
                        resizeOptions: [
                            {name: 'resizeImage:original', value: null, label: 'اصلی'},
                            {name: 'resizeImage:25', value: '25', label: '25%'},
                            {name: 'resizeImage:50', value: '50', label: '50%'},
                            {name: 'resizeImage:75', value: '75', label: '75%'}
                        ],
                        toolbar: [
                            'imageTextAlternative',
                            '|', 'imageStyle:inline', 'imageStyle:block', 'imageStyle:side',
                            '|', 'toggleImageCaption'
                        ],
                        insert: {integrations: ['upload', 'url']}
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties'
                        ]
                    },
                    mediaEmbed: {previewsInData: true},

                    removePlugins: [
                        // فقط پلاگین‌های پولی یا غیرضروری غیرفعال می‌شوند
                        'AIAssistant', 'CKBox', 'EasyImage',
                        'RealTimeCollaborativeComments', 'RealTimeCollaborativeTrackChanges',
                        'RealTimeCollaborativeRevisionHistory', 'PresenceList', 'Comments',
                        'TrackChanges', 'TrackChangesData', 'RevisionHistory', 'Pagination',
                        'WProofreader', 'MathType', 'SlashCommand', 'Template', 'DocumentOutline',
                        'TableOfContents', 'CaseChange', 'FormatPainter', 'MultiLevelList',
                        'PasteFromOfficeEnhanced', 'ExportPdf', 'ExportWord', 'AICommands', 'AIIntegration'
                    ]
                })
                .then(editor => {
                    window.editorInstance = editor;
                    editor.setData(@js($longDescription));
                })
                .catch(error => console.error(error));




        });

        function saveEditorContent() {
            if (window.editorInstance) {
                const content = window.editorInstance.getData();

                @this.set('longDescription', content);

                @this.call('save');
            }
        }

    </script>

</div>
