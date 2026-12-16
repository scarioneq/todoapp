import Sortable from 'sortablejs';

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
    document.body.classList.toggle('sidebar-open');
});

document.querySelector('[data-sidebar-overlay]')?.addEventListener('click', () => {
    document.body.classList.remove('sidebar-open');
});

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const html = document.documentElement;
        const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
        html.dataset.theme = next;

        fetch('/settings/theme', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'Accept': 'application/json',
            },
            body: JSON.stringify({ theme: next }),
        });
    });
});

const taskModal = document.querySelector('[data-task-modal]');
const projectModal = document.querySelector('[data-project-modal]');
const sectionModal = document.querySelector('[data-section-modal]');

function closeModal(modal) {
    modal?.classList.add('hidden');
}

[taskModal, projectModal, sectionModal].forEach((modal) => {
    modal?.querySelectorAll('[data-modal-close]').forEach((element) => {
        element.addEventListener('click', () => closeModal(modal));
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeModal(taskModal);
        closeModal(projectModal);
        closeModal(sectionModal);
    }
});

function refreshSectionOptions(projectId, selectedSectionId = '') {
    const form = taskModal?.querySelector('form');
    if (!form) return;

    const sectionSelect = form.elements.section_id;
    const sections = JSON.parse(form.dataset.sections ?? '{}')[projectId] ?? [];

    sectionSelect.innerHTML = '<option value="">Без категории</option>';

    sections.forEach((section) => {
        const option = document.createElement('option');
        option.value = section.id;
        option.textContent = section.name;
        if (String(section.id) === String(selectedSectionId)) option.selected = true;
        sectionSelect.appendChild(option);
    });
}

function toggleRecurrenceFields(value) {
    const block = taskModal?.querySelector('[data-recurrence-fields]');
    block?.classList.toggle('hidden', value !== 'weekly');
}

function setMethodField(form, method) {
    let input = form.elements._method;

    if (!method) {
        input?.remove();
        return;
    }

    if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = '_method';
        form.appendChild(input);
    }

    input.value = method;
}

function openTaskModal(task = null) {
    if (!taskModal) return;

    const form = taskModal.querySelector('form');
    form.reset();

    taskModal.dataset.currentTaskId = task?.id ?? '';

    setMethodField(form, '');
    form.action = form.dataset.storeUrl;
    taskModal.querySelector('[data-modal-title]').textContent = task ? 'Редактировать задачу' : 'Новая задача';

    const deleteButton = taskModal.querySelector('[data-task-delete]');
    deleteButton?.classList.toggle('hidden', !task);

    if (task) {
        form.elements.title.value = task.title;
        form.elements.description.value = task.description ?? '';
        form.elements.project_id.value = task.project_id ?? '';
        form.elements.due_date.value = task.due_date ?? '';
        form.elements.priority.value = task.priority;
        form.elements.recurrence.value = task.recurrence ?? '';

        (task.recurrence_days ?? []).forEach((day) => {
            const checkbox = form.querySelector(`input[name="recurrence_days[]"][value="${day}"]`);
            if (checkbox) checkbox.checked = true;
        });

        (task.tags ?? []).forEach((tagId) => {
            const checkbox = form.querySelector(`input[name="tags[]"][value="${tagId}"]`);
            if (checkbox) checkbox.checked = true;
        });

        setMethodField(form, 'PUT');
        form.action = task.updateUrl;
    }

    refreshSectionOptions(form.elements.project_id.value, task?.section_id ?? '');
    toggleRecurrenceFields(task?.recurrence ?? '');

    taskModal.classList.remove('hidden');
    form.elements.title.focus();
}

document.querySelectorAll('[data-task-create], [data-open-task-modal]').forEach((button) => {
    button.addEventListener('click', () => {
        openTaskModal();

        const projectId = button.dataset.projectId;
        if (!projectId) return;

        const form = taskModal.querySelector('form');
        form.elements.project_id.value = projectId;
        refreshSectionOptions(projectId, button.dataset.sectionId ?? '');
    });
});

document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-task]');
    if (!target) return;

    if (event.target.closest('[data-task-complete]')) return;

    openTaskModal(JSON.parse(target.dataset.task));
});

taskModal?.querySelectorAll('[data-due-quick]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = taskModal.querySelector('input[name="due_date"]');
        const kind = button.dataset.dueQuick;

        if (kind === '') {
            input.value = '';
            return;
        }

        const date = new Date();
        if (kind === 'tomorrow') date.setDate(date.getDate() + 1);

        const pad = (value) => String(value).padStart(2, '0');
        input.value = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    });
});

taskModal?.querySelector('[data-task-delete]')?.addEventListener('click', () => {
    const taskId = taskModal.dataset.currentTaskId;
    if (!taskId) return;

    if (!window.confirm('Удалить задачу? Это действие нельзя отменить.')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/tasks/${taskId}`;
    form.innerHTML =
        `<input type="hidden" name="_token" value="${csrfToken()}">` +
        '<input type="hidden" name="_method" value="DELETE">';

    document.body.appendChild(form);
    form.submit();
});

function openProjectModal(project = null) {
    if (!projectModal) return;

    const form = projectModal.querySelector('form');
    form.reset();

    setMethodField(form, '');
    form.action = form.dataset.storeUrl;
    projectModal.querySelector('[data-modal-title]').textContent = project ? 'Настройки проекта' : 'Новый проект';

    if (project) {
        form.elements.name.value = project.name;

        const colorInput = form.querySelector(`input[name="color"][value="${project.color}"]`);
        if (colorInput) colorInput.checked = true;

        setMethodField(form, 'PUT');
        form.action = project.updateUrl;
    }

    projectModal.classList.remove('hidden');
    form.elements.name.focus();
}

document.querySelector('[data-project-create]')?.addEventListener('click', () => openProjectModal());

document.querySelectorAll('[data-project-edit]').forEach((button) => {
    button.addEventListener('click', () => openProjectModal(JSON.parse(button.dataset.project)));
});

document.querySelectorAll('[data-kanban-list]').forEach((list) => {
    new Sortable(list, {
        group: 'tasks',
        animation: 150,
        ghostClass: 'kanban-ghost',
        onEnd: (event) => {
            const taskId = event.item.dataset.taskId;
            const column = event.to.closest('[data-kanban-column]');
            const sectionId = column?.dataset.sectionId || null;

            fetch(`/tasks/${taskId}/move`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ section_id: sectionId, index: event.newIndex }),
            })
                .then((response) => {
                    if (!response.ok) throw new Error('Не удалось переместить задачу');
                })
                .catch(() => window.location.reload());
        },
    });
});

document.querySelectorAll('[data-live-search]').forEach((input) => {
    input.addEventListener('input', () => {
        const query = input.value.trim().toLowerCase();
        let visible = 0;

        document.querySelectorAll('[data-search-text]').forEach((card) => {
            const match = query === '' || card.dataset.searchText.includes(query);
            card.classList.toggle('hidden', !match);

            if (match) visible++;
        });

        document.querySelectorAll('[data-search-empty]').forEach((el) => {
            el.classList.toggle('hidden', query === '' || visible > 0);
        });
    });
});

taskModal?.querySelector('select[name="recurrence"]')?.addEventListener('change', (event) => {
    toggleRecurrenceFields(event.target.value);
});




function openSectionModal({ title, name, action, method }) {
    if (!sectionModal) return;

    const form = sectionModal.querySelector('form');
    form.reset();
    form.elements.name.value = name ?? '';
    sectionModal.querySelector('[data-modal-title]').textContent = title;
    form.action = action;
    setMethodField(form, method);

    sectionModal.classList.remove('hidden');
    form.elements.name.focus();
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-open-project-modal]');
    if (!button) return;

    const mode = button.dataset.mode;
    const projectId = button.dataset.projectId;

    if (mode === 'edit-project') {
        openProjectModal(JSON.parse(button.dataset.project));
        return;
    }

    if (mode === 'create-section') {
        openSectionModal({
            title: 'Новая категория',
            name: '',
            action: `/projects/${projectId}/sections`,
            method: '',
        });
        return;
    }

    if (mode === 'edit-section') {
        openSectionModal({
            title: 'Настройки категории',
            name: button.dataset.sectionName,
            action: `/sections/${button.dataset.sectionId}`,
            method: 'PUT',
        });
        return;
    }

    if (mode === 'delete-section' || mode === 'delete-project') {
        const isSection = mode === 'delete-section';
        const name = button.dataset.sectionName ?? button.dataset.projectName;

        const message = isSection
            ? `Удалить категорию «${name}»? Задачи останутся в проекте.`
            : `Удалить проект «${name}»?`;

        if (!window.confirm(message)) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = isSection ? `/sections/${button.dataset.sectionId}` : `/projects/${projectId}`;
        form.innerHTML =
            `<input type="hidden" name="_token" value="${csrfToken()}">` +
            '<input type="hidden" name="_method" value="DELETE">';

        document.body.appendChild(form);
        form.submit();
    }
});

document.addEventListener('click', (event) => {
    const back = event.target.closest('[data-back]');
    if (!back) return;

    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = back.dataset.backFallback || '/inbox';
    }
});
