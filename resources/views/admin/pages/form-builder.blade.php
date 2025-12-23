@extends('admin.layout.layout')

@section('title', 'Admin | Form Builder')

@section('admin-content')


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading d-flex justify-content-between">
                    <div>
                        <h1 class="fw-bold" style="color: #003C51;">Form Builder</h1>
                    </div>
                    <div class="examplesearch-form mx-3">
                        <form action="" method="" class="example">
                            <div class="d-flex">
                                <input type="text" placeholder="Search.." value="" name="search"
                                    class="form-control">
                                <button type="submit" class="btn text-white bg-gradient-3"><i
                                        class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row my-5">
            <div class="col-lg-12">
                <div class="table-responsive">
                    <div class="card p-3">
                        <style>
                            .draggable-field {
                                padding: 10px;
                                border: 1px dashed #999;
                                margin-bottom: 6px;
                                cursor: grab;
                                background: #f8f9fa;
                            }

                            .dropzone {
                                min-height: 400px;
                                border: 2px dashed #ccc;
                                padding: 10px;
                            }
                        </style>
                        <div class="row">
                            <!-- FIELD PALETTE -->
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-header fw-bold">Fields</div>
                                    <div class="card-body">
                                        @foreach (['text', 'email', 'number', 'textarea', 'select', 'radio', 'checkbox', 'file', 'date', 'heading', 'paragraph'] as $type)
                                            <div class="draggable-field" draggable="true" data-type="{{ $type }}">
                                                {{ ucfirst($type) }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <!-- FORM CANVAS -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header fw-bold">Build Form</div>
                                    <div class="card-body dropzone" id="dropzone">
                                        <p class="text-muted text-center">Drag fields here</p>
                                    </div>
                                </div>
                            </div>
                            <!-- SETTINGS -->
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-header fw-bold">Form Settings</div>
                                    <div class="card-body">
                                        <input id="form_name" class="form-control mb-2" placeholder="Form Name">
                                        <select id="brand_id" class="form-control mb-2">
                                            <option name="brand_id">-- Select Brand --</option>
                                            @foreach ($brands as $item)
                                                <option value="{{ $item->id }}">{{ $item->brand_name }}</option>
                                            @endforeach
                                        </select>
                                        <select id="service_name" class="form-control mb-2">
                                            <option value="content">-- select service --</option>
                                            <option value="logo">Logo</option>
                                            <option value="web">Web</option>
                                            <option value="wordpress">Wordpress</option>
                                            <option value="content">Content</option>
                                            <option value="seo">SEO</option>
                                        </select>
                                        <button class="btn btn-success w-100" onclick="saveForm()">Save Form</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script>
        // Holds the form schema (definition), NOT client answers
        let fields = [];

        function uid() {
            return Math.random().toString(36).substr(2, 9);
        }
        // Make palette items draggable + set drag payload
        document.querySelectorAll('.draggable-field').forEach(el => {
            el.setAttribute('draggable', 'true');
            el.addEventListener('dragstart', e => {
                e.dataTransfer.setData('type', el.dataset.type);
            });
        });
        const dropzone = document.getElementById('dropzone');
        dropzone.addEventListener('dragover', e => e.preventDefault());
        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            const type = e.dataTransfer.getData('type');
            if (!type) return;
            // ✅ Build a clean schema object
            const field = {
                id: uid(),
                type: type,
                label: type.toUpperCase(),
                required: false
            };
            // ✅ Only options-based controls get options
            if (['select', 'radio', 'checkbox'].includes(type)) {
                field.options = ['Option 1', 'Option 2'];
            }
            fields.push(field);
            render();
        });

        function render() {
            if (!fields.length) {
                dropzone.innerHTML = '<p class="text-muted text-center">Drag fields here</p>';
                return;
            }
            dropzone.innerHTML = fields.map((f, i) => `
                    <div class="border p-2 mb-2 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Type: <strong>${f.type}</strong></small>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeField(${i})">Delete</button>
                        </div>

                        <input class="form-control mb-2"
                            value="${escapeHtml(f.label)}"
                            placeholder="Field Label"
                            onchange="fields[${i}].label=this.value">

                        ${renderOptionsEditor(f, i)}

                        <label class="d-flex align-items-center gap-2">
                            <input type="checkbox"
                                ${f.required ? 'checked' : ''}
                                onchange="fields[${i}].required=this.checked">
                            Required
                        </label>
                    </div>
                `).join('');
        }

        function renderOptionsEditor(field, index) {
            if (!['select', 'radio', 'checkbox'].includes(field.type)) return '';
            const value = (field.options && field.options.length) ?
                field.options.join('\n') :
                '';
            return `
            <textarea class="form-control mb-2"
                placeholder="Options (one per line)"
                onchange="fields[${index}].options=this.value.split('\\n').map(v=>v.trim()).filter(Boolean)">${escapeHtml(value)}</textarea>
            `;
        }

        function removeField(i) {
            fields.splice(i, 1);
            render();
        }
        // Small helper to avoid HTML injection while rendering labels/options
        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }
        async function saveForm() {
            const formName = document.getElementById('form_name').value.trim();
            const brandId = document.getElementById('brand_id').value;
            const serviceName = document.getElementById('service_name').value;

            if (!formName) return alert('Form name is required');
            if (!brandId) return alert('Brand is required');
            if (!serviceName) return alert('Service is required');
            if (!fields.length) return alert('Please add at least one field');
            try {
                const res = await fetch("{{ route('admin.forms.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        form_name: formName,
                        brand_id: brandId,
                        service_name: serviceName,
                        schema: fields
                    })
                });
                const text = await res.text();
                // If server returned HTML (error page), show it in console
                let data;
                try {
                    data = JSON.parse(text);
                } catch {
                    console.error('Non-JSON server response:', text);
                    alert('Server error (non-JSON response). Check console.');
                    return;
                }
                if (!res.ok) {
                    console.error('Server error:', data);
                    alert(data.message || 'Server error. Check console.');
                    return;
                }
                alert('Form saved successfully');
                // Optional: reset builder
                // fields = [];
                // render();
            } catch (err) {
                console.error(err);
                alert('Request failed. Check console.');
            }
        }
    </script>

@endsection
