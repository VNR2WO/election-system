document.addEventListener('DOMContentLoaded', () => {
    initLogoutConfirmation();
    initPasswordToggles();
    initUserDeactivationConfirmation();
    initTableDeleteConfirmation();
    initSidebarToggle();
    initGeographyDropdowns();
    initDynamicRepeaters();
    initPhotoPreview();
    initCameraCapture();
    initProfileUploadLoading();
    initPositionHints();
});

function initLogoutConfirmation() {
    const dialog = document.getElementById('logout-confirmation');
    const openButton = document.querySelector('[data-logout-open]');

    if (!dialog || !openButton) {
        return;
    }

    openButton.addEventListener('click', () => dialog.showModal());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const inputId = toggle.getAttribute('aria-controls');
        const input = inputId ? document.getElementById(inputId) : null;

        if (!input) {
            return;
        }

        const passwordLabel = toggle.getAttribute('aria-label')?.replace(/^(Show|Hide)\s+/i, '') || 'password';

        toggle.addEventListener('click', () => {
            const isVisible = input.type === 'text';
            const action = isVisible ? 'Show' : 'Hide';

            input.type = isVisible ? 'password' : 'text';
            toggle.textContent = action;
            toggle.setAttribute('aria-label', `${action} ${passwordLabel}`);
            toggle.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
        });
    });
}

function initUserDeactivationConfirmation() {
    const dialog = document.getElementById('user-deactivation-confirmation');
    const form = dialog?.querySelector('[data-user-deactivation-form]');
    const userName = dialog?.querySelector('[data-user-deactivation-name]');

    if (!dialog || !form || !userName) {
        return;
    }

    document.querySelectorAll('[data-user-deactivation-open]').forEach((button) => {
        button.addEventListener('click', () => {
            form.action = button.dataset.deactivateAction;
            userName.textContent = button.dataset.userName;
            dialog.showModal();
        });
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

function initTableDeleteConfirmation() {
    const dialog = document.getElementById('table-delete-confirmation');
    const title = dialog?.querySelector('[data-confirmation-title]');
    const message = dialog?.querySelector('[data-confirmation-message]');
    const confirmButton = dialog?.querySelector('[data-confirmation-submit]');

    if (!dialog || !title || !message || !confirmButton) {
        return;
    }

    let pendingForm = null;
    let pendingSubmitter = null;

    document.querySelectorAll('[data-confirmation-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            pendingForm = trigger.form;
            pendingSubmitter = trigger;
            title.textContent = trigger.dataset.confirmationTitle;
            message.textContent = trigger.dataset.confirmationMessage;
            confirmButton.textContent = trigger.dataset.confirmationSubmitLabel;
            dialog.showModal();
        });
    });

    confirmButton.addEventListener('click', () => {
        if (!pendingForm || !pendingSubmitter) {
            return;
        }

        const form = pendingForm;
        const submitter = pendingSubmitter;
        pendingForm = null;
        pendingSubmitter = null;

        dialog.close();
        form.requestSubmit(submitter);
    });

    dialog.addEventListener('close', () => {
        pendingForm = null;
        pendingSubmitter = null;
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}

function initSidebarToggle() {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtns = document.querySelectorAll('[data-sidebar-close]');
    const collapseBtn = document.querySelector('[data-sidebar-collapse]');

    if (!sidebar || !backdrop) {
        return;
    }

    const toggleMobileDrawer = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    };

    if (openBtn) {
        openBtn.addEventListener('click', () => toggleMobileDrawer(true));
    }

    closeBtns.forEach((btn) => {
        btn.addEventListener('click', () => toggleMobileDrawer(false));
    });

    if (collapseBtn) {
        const storageKey = 'ph_election_sidebar_expanded';
        const textElements = sidebar.querySelectorAll('[data-sidebar-text]');
        const navLinks = sidebar.querySelectorAll('[data-sidebar-link]');
        const headerBox = sidebar.querySelector('[data-sidebar-header]');
        const userBox = sidebar.querySelector('[data-sidebar-user]');
        const logoutBtn = sidebar.querySelector('[data-sidebar-logout]');
        const arrowIcon = collapseBtn.querySelector('[data-sidebar-arrow]');

        const applyExpandedState = (expanded) => {
            sidebar.dataset.collapsed = expanded ? 'false' : 'true';
            sidebar.classList.toggle('lg:w-64', expanded);
            sidebar.classList.toggle('lg:w-20', !expanded);

            textElements.forEach((el) => {
                el.classList.toggle('lg:hidden', !expanded);
            });

            navLinks.forEach((link) => {
                link.classList.toggle('lg:justify-center', !expanded);
                link.classList.toggle('lg:px-0', !expanded);
                link.classList.toggle('lg:px-3', expanded);
            });

            if (headerBox) {
                headerBox.classList.toggle('lg:justify-center', !expanded);
                headerBox.classList.toggle('lg:justify-between', expanded);
                headerBox.classList.toggle('lg:px-3', !expanded);
                headerBox.classList.toggle('lg:px-5', expanded);
            }

            if (userBox) {
                userBox.classList.toggle('lg:justify-center', !expanded);
            }

            if (logoutBtn) {
                logoutBtn.classList.toggle('lg:px-0', !expanded);
                logoutBtn.classList.toggle('lg:px-3', expanded);
            }

            if (arrowIcon) {
                arrowIcon.classList.toggle('rotate-180', expanded);
            }

            collapseBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            collapseBtn.setAttribute('title', expanded ? 'Collapse sidebar' : 'Expand sidebar');
        };

        const savedExpanded = window.localStorage.getItem(storageKey) === 'true';
        applyExpandedState(savedExpanded);

        collapseBtn.addEventListener('click', () => {
            const currentlyExpanded = sidebar.dataset.collapsed === 'false';
            const nextExpanded = !currentlyExpanded;
            applyExpandedState(nextExpanded);
            window.localStorage.setItem(storageKey, nextExpanded ? 'true' : 'false');
        });
    }
}

function initGeographyDropdowns() {
    const form = document.querySelector('[data-geography-form]');
    if (!form) {
        return;
    }

    const regionSelect = form.querySelector('#region_id');
    const provinceSelect = form.querySelector('#province_id');
    const citySelect = form.querySelector('#city_municipality_id');
    const barangaySelect = form.querySelector('#barangay_id');

    const provincesUrl = form.dataset.provincesUrl;
    const citiesUrl = form.dataset.citiesUrl;
    const barangaysUrl = form.dataset.barangaysUrl;

    if (!regionSelect || !provinceSelect || !citySelect || !barangaySelect) {
        return;
    }

    const resetSelect = (select, placeholder) => {
        select.innerHTML = '';
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = placeholder;
        select.appendChild(opt);
    };

    const loadCities = async (regionId, provinceId) => {
        resetSelect(citySelect, 'Loading cities/municipalities...');
        resetSelect(barangaySelect, '-- Select Barangay (Optional) --');

        if (!regionId) {
            resetSelect(citySelect, '-- Select City / Municipality --');
            return;
        }

        const params = new URLSearchParams({ region_id: regionId });
        if (provinceId) {
            params.set('province_id', provinceId);
        }

        const response = await fetch(`${citiesUrl}?${params.toString()}`, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            resetSelect(citySelect, '-- Unable to load cities/municipalities --');
            return;
        }

        const data = await response.json();
        resetSelect(citySelect, '-- Select City / Municipality --');

        data.cities_municipalities.forEach((item) => {
            const option = document.createElement('option');
            option.value = String(item.id);
            option.textContent = `${item.name} (${item.type})`;
            citySelect.appendChild(option);
        });
    };

    regionSelect.addEventListener('change', async () => {
        const regionId = regionSelect.value;
        resetSelect(provinceSelect, '-- Select Province --');
        resetSelect(citySelect, '-- Select City / Municipality --');
        resetSelect(barangaySelect, '-- Select Barangay --');

        if (!regionId) {
            return;
        }

        resetSelect(provinceSelect, 'Loading provinces...');

        const response = await fetch(`${provincesUrl}?region_id=${encodeURIComponent(regionId)}`, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            resetSelect(provinceSelect, '-- Unable to load provinces --');
            return;
        }

        const data = await response.json();
        resetSelect(
            provinceSelect,
            data.provinces.length === 0
                ? 'No Province (Independent Cities / NCR)'
                : '-- Select Province --'
        );

        data.provinces.forEach((province) => {
            const option = document.createElement('option');
            option.value = String(province.id);
            option.textContent = province.name;
            provinceSelect.appendChild(option);
        });

        if (data.has_independent_cities) {
            if (data.provinces.length > 0) {
                const independentOpt = document.createElement('option');
                independentOpt.value = '';
                independentOpt.textContent = 'Independent Cities (No Province)';
                provinceSelect.appendChild(independentOpt);
            }
            await loadCities(regionId, '');
        }
    });

    provinceSelect.addEventListener('change', async () => {
        const regionId = regionSelect.value;
        const provinceId = provinceSelect.value;

        if (!regionId) {
            return;
        }

        await loadCities(regionId, provinceId);
    });

    citySelect.addEventListener('change', async () => {
        const cityId = citySelect.value;
        resetSelect(barangaySelect, '-- Select Barangay --');

        if (!cityId) {
            return;
        }

        resetSelect(barangaySelect, 'Loading barangays...');

        const response = await fetch(`${barangaysUrl}?city_municipality_id=${encodeURIComponent(cityId)}`, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            resetSelect(barangaySelect, '-- Unable to load barangays --');
            return;
        }

        const data = await response.json();
        resetSelect(barangaySelect, '-- Select Barangay --');

        data.barangays.forEach((barangay) => {
            const option = document.createElement('option');
            option.value = String(barangay.id);
            option.textContent = barangay.name;
            barangaySelect.appendChild(option);
        });
    });
}

function initDynamicRepeaters() {
    document.querySelectorAll('[data-repeater]').forEach((container) => {
        const list = container.querySelector('[data-repeater-list]');
        const template = container.querySelector('template[data-repeater-template]');
        const addBtn = container.querySelector('[data-repeater-add]');
        let nextIndex = Number(container.dataset.nextIndex || list?.children.length || 0);

        if (!list || !template || !addBtn) {
            return;
        }

        const bindRowEvents = (row) => {
            const removeBtn = row.querySelector('[data-repeater-remove]');
            if (removeBtn) {
                removeBtn.addEventListener('click', () => {
                    row.remove();
                });
            }

            const currentCheckbox = row.querySelector('[data-is-current]');
            const endDateInput = row.querySelector('[data-end-date]');
            if (currentCheckbox && endDateInput) {
                const syncEndDate = () => {
                    endDateInput.disabled = currentCheckbox.checked;
                    if (currentCheckbox.checked) {
                        endDateInput.value = '';
                    }
                };
                currentCheckbox.addEventListener('change', syncEndDate);
                syncEndDate();
            }
        };

        list.querySelectorAll('[data-repeater-item]').forEach(bindRowEvents);

        addBtn.addEventListener('click', () => {
            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
            nextIndex += 1;

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const row = wrapper.firstElementChild;
            if (row) {
                list.appendChild(row);
                bindRowEvents(row);
            }
        });
    });
}

function initPhotoPreview() {
    const input = document.querySelector('[data-photo-input]');
    const preview = document.querySelector('[data-photo-preview]');
    const placeholder = document.querySelector('[data-photo-placeholder]');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            if (typeof event.target?.result === 'string') {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }
            }
        };
        reader.readAsDataURL(file);
    });
}

function initCameraCapture() {
    const input = document.querySelector('[data-photo-input]');
    const openButton = document.querySelector('[data-camera-open]');
    const cameraContainer = document.querySelector('[data-camera-container]');
    const video = document.querySelector('[data-camera-video]');
    const captureButton = document.querySelector('[data-camera-capture]');
    const closeButton = document.querySelector('[data-camera-close]');
    const message = document.querySelector('[data-camera-message]');

    if (!input || !openButton || !cameraContainer || !video || !captureButton || !closeButton || !message) {
        return;
    }

    let stream = null;

    const showMessage = (text, isError = false) => {
        message.textContent = text;
        message.classList.remove('hidden', 'text-rose-700', 'text-emerald-700');
        message.classList.add(isError ? 'text-rose-700' : 'text-emerald-700');
    };

    const stopCamera = () => {
        stream?.getTracks().forEach((track) => track.stop());
        stream = null;
        video.srcObject = null;
        cameraContainer.classList.add('hidden');
        openButton.classList.remove('hidden');
        captureButton.disabled = true;
    };

    openButton.addEventListener('click', async () => {
        message.textContent = '';
        message.classList.add('hidden');

        if (!navigator.mediaDevices?.getUserMedia) {
            showMessage('Camera access requires HTTPS or localhost. You can choose a photo file instead.', true);
            return;
        }

        openButton.disabled = true;

        try {
            const facingMode = openButton.dataset.cameraFacingMode || 'environment';
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: facingMode } },
                audio: false,
            });
            video.srcObject = stream;
            await video.play();
            cameraContainer.classList.remove('hidden');
            openButton.classList.add('hidden');
            captureButton.disabled = false;
        } catch (error) {
            stopCamera();

            const errorMessage = error.name === 'NotAllowedError'
                ? 'Camera permission was denied. Allow camera access or choose a photo file.'
                : error.name === 'NotFoundError'
                    ? 'No camera was found. Choose a photo file instead.'
                    : 'Could not open the camera. Check permissions or choose a photo file.';

            showMessage(errorMessage, true);
        } finally {
            openButton.disabled = false;
        }
    });

    captureButton.addEventListener('click', async () => {
        if (!stream || !video.videoWidth || !video.videoHeight) {
            showMessage('Wait for the camera preview before capturing a photo.', true);
            return;
        }

        if (typeof DataTransfer === 'undefined') {
            showMessage('Camera capture is not supported in this browser. Choose a photo file instead.', true);
            return;
        }

        captureButton.disabled = true;

        try {
            const canvas = document.createElement('canvas');
            const scale = Math.min(1, 1280 / Math.max(video.videoWidth, video.videoHeight));
            canvas.width = Math.round(video.videoWidth * scale);
            canvas.height = Math.round(video.videoHeight * scale);

            const context = canvas.getContext('2d');
            if (!context) {
                showMessage('Could not capture a photo. Choose a photo file instead.', true);
                return;
            }

            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            let photoBlob = null;
            for (let quality = 0.8; quality >= 0.5; quality -= 0.1) {
                photoBlob = await new Promise((resolve) => {
                    canvas.toBlob(resolve, 'image/jpeg', quality);
                });

                if (!photoBlob || photoBlob.size <= 2 * 1024 * 1024) {
                    break;
                }
            }

            if (!photoBlob || photoBlob.size > 2 * 1024 * 1024) {
                showMessage('The photo is too large to upload. Choose a smaller photo file instead.', true);
                return;
            }

            const fileName = openButton.dataset.cameraFilename || 'candidate-photo.jpg';
            const file = new File([photoBlob], fileName, { type: 'image/jpeg' });
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));

            stopCamera();
            showMessage('Photo captured. You can retake it or choose another file.');
        } catch {
            showMessage('Could not capture a photo. Choose a photo file instead.', true);
        } finally {
            if (stream) {
                captureButton.disabled = false;
            }
        }
    });

    closeButton.addEventListener('click', () => {
        stopCamera();
        message.textContent = '';
        message.classList.add('hidden');
    });

    window.addEventListener('pagehide', stopCamera, { once: true });
}

function initProfileUploadLoading() {
    const form = document.querySelector('[data-profile-form]');
    const input = form?.querySelector('[data-photo-input]');
    const overlay = document.querySelector('[data-profile-upload-loading]');
    const submitButton = form?.querySelector('[data-profile-upload-submit]');

    if (!form || !input || !overlay || !submitButton) {
        return;
    }

    form.addEventListener('submit', (event) => {
        if (!input.files?.length) {
            return;
        }

        event.preventDefault();
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        overlay.setAttribute('aria-hidden', 'false');
        submitButton.disabled = true;
        submitButton.classList.add('opacity-70', 'cursor-wait');

        window.setTimeout(() => form.submit(), 150);
    });
}

function initPositionHints() {
    const positionSelect = document.getElementById('position_id');
    const hintBox = document.getElementById('position-geography-hint');

    if (!positionSelect || !hintBox) {
        return;
    }

    const levelMessages = {
        national: 'National position: Region is required for filing location; Province, City/Municipality, and Barangay are optional.',
        regional: 'Regional / Legislative position: Region is required; select Province or City/Municipality if applicable.',
        provincial: 'Provincial position: Region and Province are required.',
        city: 'City / Municipal executive or council position: Region and City/Municipality are required (Province optional for independent cities).',
        municipal: 'Municipal position: Region, Province, and Municipality are required.',
        barangay: 'Barangay / SK position: Region, City/Municipality, and Barangay are required.',
    };

    const updateHint = () => {
        const selectedOption = positionSelect.options[positionSelect.selectedIndex];
        const level = selectedOption?.dataset.level;
        hintBox.textContent = level && levelMessages[level]
            ? levelMessages[level]
            : 'Select a position to see the required Philippine geographical scope.';
    };

    positionSelect.addEventListener('change', updateHint);
    updateHint();
}
