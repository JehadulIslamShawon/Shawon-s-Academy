  $(document).ready(function() {
            // Initialize variables
            let modules = [];
            let currentModuleId = null;
            let editMode = {
                module: null,
                content: null
            };

            // Generate unique IDs
            function generateId() {
                return Date.now().toString(36) + Math.random().toString(36).substr(2);
            }

            // Update preview
            function updatePreview() {
                $('#preview-title').text($('#courseTitle').val() || 'Course Title');
                $('#preview-description').text($('#courseDescription').val() || 'Course description will appear here.');
                $('#preview-modules').text(modules.length);

                let totalContents = 0;
                modules.forEach(module => {
                    totalContents += module.contents.length;
                });
                $('#preview-contents').text(totalContents);

                // Update modules list in preview
                const modulesList = $('#preview-modules-list');
                modulesList.empty();

                if (modules.length === 0) {
                    modulesList.append('<p class="text-muted small">No modules added yet</p>');
                } else {
                    modules.forEach(module => {
                        modulesList.append(`
                            <div class="mb-2">
                                <i class="fas fa-folder me-1 text-primary"></i>
                                <span class="module-preview-title">${module.title}</span>
                                <span class="badge bg-secondary ms-1">${module.contents.length}</span>
                            </div>
                        `);
                    });
                }
            }

            // Show module modal
            $('#add-module').click(function() {
                editMode.module = null;
                $('#module-form')[0].reset();
                $('#moduleModal .modal-title').text('Add Module');
                $('#moduleModal').modal('show');
            });

            // Save module
            $('#save-module').click(function() {
                const title = $('#moduleTitle').val();
                const objectives = $('#moduleObjective').val();

                if (!title) {
                    alert('Module title is required');
                    return;
                }

                if (editMode.module) {
                    // Update existing module
                    const module = modules.find(m => m.id === editMode.module);
                    module.title = title;
                    module.objectives = objectives;

                    // Update UI
                    $(`#module-${editMode.module} .module-title`).text(title);
                } else {
                    // Create new module
                    const newModule = {
                        id: generateId(),
                        title: title,
                        objectives: objectives,
                        contents: []
                    };

                    modules.push(newModule);

                    // Add to UI
                    const moduleElement = `
                        <div class="card module-card mb-3" id="module-${newModule.id}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="module-title">${title}</h5>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary add-content me-1" data-module-id="${newModule.id}">
                                            <i class="fas fa-plus me-1"></i> Add Content
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary edit-module me-1" data-module-id="${newModule.id}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-module" data-module-id="${newModule.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="module-objectives text-muted small">${objectives || 'No objectives specified'}</p>

                                <div class="content-list mt-3" id="content-list-${newModule.id}">
                                    <div class="empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <p>No content added yet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    if ($('#modules-container .empty-state').length) {
                        $('#modules-container').html(moduleElement);
                    } else {
                        $('#modules-container').append(moduleElement);
                    }
                }

                $('#moduleModal').modal('hide');
                updatePreview();
                attachModuleEvents();
            });

            // Edit module
            $(document).on('click', '.edit-module', function() {
                const moduleId = $(this).data('module-id');
                const module = modules.find(m => m.id === moduleId);

                if (module) {
                    editMode.module = moduleId;
                    $('#moduleTitle').val(module.title);
                    $('#moduleObjective').val(module.objectives);
                    $('#moduleModal .modal-title').text('Edit Module');
                    $('#moduleModal').modal('show');
                }
            });

            // Delete module
            $(document).on('click', '.delete-module', function() {
                const moduleId = $(this).data('module-id');
                if (confirm('Are you sure you want to delete this module and all its contents?')) {
                    modules = modules.filter(m => m.id !== moduleId);
                    $(`#module-${moduleId}`).remove();

                    if (modules.length === 0) {
                        $('#modules-container').html(`
                            <div class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                <p>No modules added yet. Click "Add Module" to get started.</p>
                            </div>
                        `);
                    }

                    updatePreview();
                }
            });

            // Add content
            $(document).on('click', '.add-content', function() {
                currentModuleId = $(this).data('module-id');
                editMode.content = null;
                $('#content-form')[0].reset();
                $('#contentModal .modal-title').text('Add Content');
                $('#contentModal').modal('show');
            });

            // Save content
            $('#save-content').click(function() {
                const title = $('#contentTitle').val();
                const type = $('#contentType').val();
                const body = $('#contentBody').val();

                if (!title || !type || !body) {
                    alert('All content fields are required');
                    return;
                }

                const module = modules.find(m => m.id === currentModuleId);
                if (!module) return;

                if (editMode.content) {
                    // Update existing content
                    const content = module.contents.find(c => c.id === editMode.content);
                    content.title = title;
                    content.type = type;
                    content.body = body;

                    // Update UI
                    const contentElement = $(`#content-${editMode.content}`);
                    contentElement.find('.content-title').text(title);
                    contentElement.find('.content-type').text(type.charAt(0).toUpperCase() + type.slice(1));
                    contentElement.find('.content-body').text(body.length > 100 ? body.substring(0, 100) + '...' : body);
                } else {
                    // Create new content
                    const newContent = {
                        id: generateId(),
                        title: title,
                        type: type,
                        body: body
                    };

                    module.contents.push(newContent);

                    // Add to UI
                    const contentElement = `
                        <div class="content-item" id="content-${newContent.id}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="content-type-badge">${type.charAt(0).toUpperCase() + type.slice(1)}</span>
                                    <span class="content-title fw-bold">${title}</span>
                                </div>
                                <div>
                                    <button class="btn btn-sm btn-outline-secondary edit-content me-1" data-content-id="${newContent.id}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-content" data-content-id="${newContent.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="content-body text-muted small mb-0">${body.length > 100 ? body.substring(0, 100) + '...' : body}</p>
                        </div>
                    `;

                    const contentList = $(`#content-list-${currentModuleId}`);
                    if (contentList.find('.empty-state').length) {
                        contentList.html(contentElement);
                    } else {
                        contentList.append(contentElement);
                    }
                }

                $('#contentModal').modal('hide');
                updatePreview();
                attachContentEvents();
            });

            // Edit content
            $(document).on('click', '.edit-content', function() {
                const contentId = $(this).data('content-id');
                const module = modules.find(m => m.contents.some(c => c.id === contentId));

                if (module) {
                    const content = module.contents.find(c => c.id === contentId);
                    currentModuleId = module.id;
                    editMode.content = contentId;

                    $('#contentTitle').val(content.title);
                    $('#contentType').val(content.type);
                    $('#contentBody').val(content.body);

                    $('#contentModal .modal-title').text('Edit Content');
                    $('#contentModal').modal('show');
                }
            });

            // Delete content
            $(document).on('click', '.delete-content', function() {
                const contentId = $(this).data('content-id');
                if (confirm('Are you sure you want to delete this content?')) {
                    for (let i = 0; i < modules.length; i++) {
                        const module = modules[i];
                        const contentIndex = module.contents.findIndex(c => c.id === contentId);

                        if (contentIndex !== -1) {
                            module.contents.splice(contentIndex, 1);
                            $(`#content-${contentId}`).remove();

                            if (module.contents.length === 0) {
                                $(`#content-list-${module.id}`).html(`
                                    <div class="empty-state">
                                        <i class="fas fa-file-alt"></i>
                                        <p>No content added yet.</p>
                                    </div>
                                `);
                            }

                            break;
                        }
                    }

                    updatePreview();
                }
            });

            // Save course
            $('#save-course').click(function() {
                // Validate course form
                const courseTitle = $('#courseTitle').val();
                const courseDescription = $('#courseDescription').val();
                const courseCategory = $('#courseCategory').val();
                const courseLevel = $('#courseLevel').val();

                if (!courseTitle || !courseDescription || !courseCategory || !courseLevel) {
                    alert('Please fill in all course details');
                    return;
                }

                if (modules.length === 0) {
                    alert('Please add at least one module to your course');
                    return;
                }

                for (const module of modules) {
                    if (module.contents.length === 0) {
                        alert(`Module "${module.title}" has no content. Please add content to all modules.`);
                        return;
                    }
                }

                // Prepare course data
                const courseData = {
                    title: courseTitle,
                    description: courseDescription,
                    category: courseCategory,
                    level: courseLevel,
                    modules: modules
                };

                // Simulate saving to backend
                console.log('Saving course:', courseData);

                // Show success message
                alert('Course saved successfully!');

                // In a real application, you would send this data to the server
                // using AJAX or form submission
            });

            // Attach event handlers to modules
            function attachModuleEvents() {
                $('.edit-module, .delete-module, .add-content').off('click').on('click', function() {
                    // Handlers are already attached via event delegation
                });
            }

            // Attach event handlers to content items
            function attachContentEvents() {
                $('.edit-content, .delete-content').off('click').on('click', function() {
                    // Handlers are already attached via event delegation
                });
            }

            // Initialize preview
            updatePreview();
        });
        // id preview for audio video pdf and  word file
document.querySelector('form').addEventListener('change', function(e){
  const preview = document.getElementById('preview');
  preview.innerHTML = ''; // reset
  const files = e.target.form.elements;

  function showFile(inputName, renderCallback) {
    const f = files[inputName]?.files?.[0];
    if (!f) return;
    const url = URL.createObjectURL(f);
    renderCallback(url, f);
  }

  showFile('pdf', (url,f) => {
    const obj = document.createElement('iframe');
    obj.src = url;
    obj.style.width = '100%';
    obj.style.height = '500px';
    preview.appendChild(document.createTextNode('PDF preview:'));
    preview.appendChild(obj);
  });

  showFile('word', (url,f) => {
    // Browsers can't natively render .doc/.docx well.
    // Offer download link or try Google Docs viewer (requires public URL)
    const a = document.createElement('a');
    a.href = url;
    a.download = f.name;
    a.textContent = 'Download / open Word file';
    preview.appendChild(a);
  });

  showFile('video', (url,f) => {
    const vid = document.createElement('video');
    vid.controls = true;
    vid.src = url;
    vid.style.maxWidth = '100%';
    preview.appendChild(document.createTextNode('Video preview:'));
    preview.appendChild(vid);
  });

  showFile('audio', (url,f) => {
    const aud = document.createElement('audio');
    aud.controls = true;
    aud.src = url;
    preview.appendChild(document.createTextNode('Audio preview:'));
    preview.appendChild(aud);
  });
});
