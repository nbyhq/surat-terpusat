import Chart from 'chart.js/auto';
document.addEventListener('DOMContentLoaded', () => {
    // Sidebar mobile
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openButton = document.querySelector('[data-sidebar-open]');
    const closeButton = document.querySelector('[data-sidebar-close]');

    if (sidebar && backdrop && openButton && closeButton) {
        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        openButton.addEventListener('click', openSidebar);
        closeButton.addEventListener('click', closeSidebar);
        backdrop.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    }

    // Login: show/hide password without changing form submission semantics.
    const passwordToggle = document.querySelector('[data-password-toggle]');
    const passwordInput = document.querySelector('[data-password-input]');

    if (passwordToggle && passwordInput) {
        const showIcon = passwordToggle.querySelector('[data-eye-show]');
        const hideIcon = passwordToggle.querySelector('[data-eye-hide]');

        passwordToggle.addEventListener('click', () => {
            const revealPassword = passwordInput.type === 'password';
            passwordInput.type = revealPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-pressed', String(revealPassword));
            passwordToggle.setAttribute(
                'aria-label',
                revealPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            if (showIcon) showIcon.hidden = revealPassword;
            if (hideIcon) hideIcon.hidden = !revealPassword;
            passwordInput.focus();
        });
    }

    // Give clear feedback while the browser submits the regular POST login form.
    const loginForm = document.querySelector('[data-login-form]');
    const loginSubmit = document.querySelector('[data-login-submit]');

    if (loginForm && loginSubmit) {
        loginForm.addEventListener('submit', () => {
            if (!loginForm.checkValidity()) return;

            loginSubmit.disabled = true;
            loginSubmit.setAttribute('aria-busy', 'true');

            const submitLabel = loginSubmit.querySelector('[data-submit-label]');
            const submitSpinner = loginSubmit.querySelector('[data-submit-spinner]');
            const submitArrow = loginSubmit.querySelector('.st-login-submit-arrow');

            if (submitLabel) submitLabel.textContent = 'Memproses...';
            if (submitSpinner) submitSpinner.hidden = false;
            if (submitArrow) submitArrow.hidden = true;
        });
    }

    // Menampilkan pilihan penerima yang sesuai.
    const recipientType = document.querySelector('[data-recipient-type]');

    if (recipientType) {
        const updateRecipientFields = () => {
            document.querySelectorAll('[data-recipient-section]').forEach((section) => {
                const active = section.dataset.recipientSection === recipientType.value;
                const select = section.querySelector('select');

                section.hidden = !active;

                if (select) {
                    select.disabled = !active;
                    select.required = active && !select.hasAttribute('data-recipient-optional');
                }
            });
        };

        recipientType.addEventListener('change', updateRecipientFields);
        updateRecipientFields();
    }


    // Sinkronisasi dropdown Pegawai dan Divisi.
    const employeeDivisionFilter = document.getElementById('employee_division');
    const employeeSelect = document.getElementById('employee_nipeg');

    if (employeeDivisionFilter && employeeSelect) {
        const employeeOptions = Array.from(employeeSelect.options)
            .filter(option => option.value !== '');

        // Filter pegawai berdasarkan divisi yang dipilih.
        const updateEmployeeOptions = () => {
            const selectedDivision = employeeDivisionFilter.value;
            const selectedEmployee = employeeSelect.selectedOptions[0];

            // Kosongkan pegawai apabila tidak sesuai dengan divisi.
            if (
                selectedEmployee?.value &&
                selectedDivision !== '' &&
                selectedEmployee.dataset.division !== selectedDivision
            ) {
                employeeSelect.value = '';
            }

            employeeOptions.forEach(option => {
                const matchesDivision =
                    selectedDivision === '' ||
                    option.dataset.division === selectedDivision;

                option.hidden = !matchesDivision;
                option.disabled = !matchesDivision;
            });
        };

        // Ketika pegawai dipilih, dropdown divisi otomatis mengikuti.
        const syncDivisionFromEmployee = () => {
            const selectedEmployee = employeeSelect.selectedOptions[0];

            if (!selectedEmployee?.value) {
                updateEmployeeOptions();
                return;
            }

            const employeeDivision =
                selectedEmployee.dataset.division || '__NO_DIVISION__';

            const matchingDivision = Array.from(
                employeeDivisionFilter.options
            ).find(option => option.value === employeeDivision);

            if (matchingDivision) {
                employeeDivisionFilter.value = employeeDivision;
            }

            updateEmployeeOptions();
        };

        // Operator boleh memilih divisi terlebih dahulu.
        employeeDivisionFilter.addEventListener(
            'change',
            updateEmployeeOptions
        );

        // Operator boleh memilih pegawai terlebih dahulu.
        employeeSelect.addEventListener(
            'change',
            syncDivisionFromEmployee
        );

        // Pulihkan divisi berdasarkan pegawai lama jika ada.
        if (employeeSelect.value) {
            syncDivisionFromEmployee();
        } else {
            updateEmployeeOptions();
        }
    }

    // Master Data dropdown: close when clicking outside or pressing Escape.
    const masterDataMenus = Array.from(document.querySelectorAll('[data-master-data-menu]'));

    if (masterDataMenus.length) {
        document.addEventListener('click', (event) => {
            masterDataMenus.forEach((menu) => {
                if (menu.open && !menu.contains(event.target)) {
                    menu.open = false;
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;

            masterDataMenus.forEach((menu) => {
                if (menu.open) {
                    menu.open = false;
                    menu.querySelector('summary')?.focus();
                }
            });
        });

        masterDataMenus.forEach((menu) => {
            menu.addEventListener('toggle', () => {
                if (!menu.open) return;

                masterDataMenus.forEach((otherMenu) => {
                    if (otherMenu !== menu) otherMenu.open = false;
                });
            });
        });
    }
});

// Normalize Indonesian mobile numbers for Office Boy and Tenant PIC fields.
const normalizeIndonesianMobileInput = (input) => {
    let digits = input.value.replace(/\D/g, '');

    if (digits.startsWith('62')) {
        digits = digits.slice(2);
    }

    if (digits.startsWith('0')) {
        digits = digits.slice(1);
    }

    input.value = digits.slice(0, 12);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-indonesia-mobile-phone]').forEach((input) => {
        normalizeIndonesianMobileInput(input);
    });
});

document.addEventListener('input', (event) => {
    const input = event.target.closest('[data-indonesia-mobile-phone]');

    if (!input) return;

    normalizeIndonesianMobileInput(input);
});

// SURAT TERPUSAT — polished report charts (Chart.js).
const stReportFont = 'Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
const stReportNumber = new Intl.NumberFormat('id-ID');

Chart.defaults.font.family = stReportFont;
Chart.defaults.font.size = 12;
Chart.defaults.color = '#5f6f86';
Chart.defaults.animation.duration = 650;

const stReportDoughnutCenter = {
    id: 'stReportDoughnutCenter',
    afterDraw(chart) {
        if (chart.config.type !== 'doughnut') return;

        const values = (chart.data.datasets || []).flatMap((dataset) => dataset.data || []);
        const total = values.reduce((sum, value) => sum + (Number(value) || 0), 0);
        if (!total || !chart.chartArea) return;

        const { ctx, chartArea } = chart;
        const centerX = (chartArea.left + chartArea.right) / 2;
        const centerY = (chartArea.top + chartArea.bottom) / 2;

        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillStyle = '#8a97aa';
        ctx.font = `600 10px ${stReportFont}`;
        ctx.fillText('TOTAL DOKUMEN', centerX, centerY - 12);
        ctx.fillStyle = '#1d2e49';
        ctx.font = `750 25px ${stReportFont}`;
        ctx.fillText(stReportNumber.format(total), centerX, centerY + 13);
        ctx.restore();
    },
};

const initializeStReportCharts = () => {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (Chart.getChart(canvas)) return;

        let config;
        try {
            config = JSON.parse(canvas.dataset.chart);
        } catch (error) {
            console.error('Konfigurasi grafik laporan tidak valid:', error);
            return;
        }

        // Convert the old pie chart to a cleaner doughnut presentation.
        if (config.type === 'pie') config.type = 'doughnut';

        const isDoughnut = config.type === 'doughnut';
        config.options = config.options || {};
        config.options.responsive = true;
        config.options.maintainAspectRatio = false;
        config.options.animation = {
            duration: 650,
            easing: 'easeOutQuart',
            ...(config.options.animation || {}),
        };
        config.options.layout = {
            padding: isDoughnut ? 14 : { top: 8, right: 14, bottom: 8, left: 8 },
            ...(config.options.layout || {}),
        };
        config.options.interaction = {
            mode: 'index',
            intersect: false,
            ...(config.options.interaction || {}),
        };

        config.options.plugins = config.options.plugins || {};
        const currentLegend = config.options.plugins.legend || {};
        config.options.plugins.legend = {
            display: true,
            position: isDoughnut ? 'bottom' : 'top',
            align: isDoughnut ? 'center' : 'start',
            ...currentLegend,
            labels: {
                color: '#68778d',
                usePointStyle: false,
                pointStyle: 'rect',
                boxWidth: 12,
                boxHeight: 12,
                padding: 18,
                font: { family: stReportFont, size: 12, weight: '600' },
                ...(currentLegend.labels || {}),
            },
        };

        const currentTooltip = config.options.plugins.tooltip || {};
        config.options.plugins.tooltip = {
            backgroundColor: '#172944',
            titleColor: '#ffffff',
            bodyColor: '#eaf0fa',
            borderColor: 'rgba(255,255,255,.14)',
            borderWidth: 1,
            cornerRadius: 6,
            padding: 11,
            displayColors: true,
            boxPadding: 5,
            titleFont: { family: stReportFont, size: 12, weight: '700' },
            bodyFont: { family: stReportFont, size: 12, weight: '500' },
            ...currentTooltip,
            callbacks: {
                ...(currentTooltip.callbacks || {}),
                label(context) {
                    const rawValue = context.raw ?? (
                        context.chart?.options?.indexAxis === 'y'
                            ? context.parsed?.x
                            : context.parsed?.y
                    ) ?? 0;
                    const label = context.dataset?.label || context.label || '';
                    return `${label ? `${label}: ` : ''}${stReportNumber.format(Number(rawValue) || 0)} dokumen`;
                },
            },
        };

        if (isDoughnut) {
            config.options.cutout = '68%';
            config.options.rotation = -90;
            config.options.radius = '92%';
            (config.data.datasets || []).forEach((dataset) => {
                dataset.borderColor = '#ffffff';
                dataset.borderWidth = 4;
                dataset.hoverOffset = 8;
                dataset.hoverBorderWidth = 4;
            });
            config.plugins = [...(config.plugins || []).filter((plugin) => plugin?.id !== 'stReportDoughnutCenter'), stReportDoughnutCenter];
        } else if (config.type === 'bar') {
            // Grouped horizontal bars: compare each document category side by side.
            config.options.indexAxis = 'y';
            config.options.borderRadius = 0;
            config.options.barPercentage = 0.84;
            config.options.categoryPercentage = 0.82;

            (config.data.datasets || []).forEach((dataset) => {
                // Remove the old stack grouping so all four categories render separately.
                delete dataset.stack;
                dataset.borderRadius = 0;
                dataset.borderSkipped = false;
                dataset.borderWidth = 0;
                dataset.barPercentage = 0.84;
                dataset.categoryPercentage = 0.82;
                dataset.maxBarThickness = 18;
            });

            config.options.scales = config.options.scales || {};
            Object.entries(config.options.scales).forEach(([axis, scale]) => {
                scale.stacked = false;
                scale.grid = {
                    color: axis === 'x' ? '#e9eef5' : 'rgba(233,238,245,0)',
                    drawTicks: false,
                    ...(scale.grid || {}),
                };
                scale.border = { display: false, ...(scale.border || {}) };
                scale.ticks = {
                    color: '#748198',
                    padding: 8,
                    font: { family: stReportFont, size: 11, weight: '500' },
                    ...(scale.ticks || {}),
                };
            });
        }

        // ST INTEGER REPORT AXIS BEGIN
        if (config.type === 'bar') {
            const valueAxis = config.options.indexAxis === 'y' ? 'x' : 'y';
            const valueScale = config.options.scales?.[valueAxis];
            const datasets = config.data.datasets || [];
            const maximumValue = Math.max(
                0,
                ...datasets.flatMap((dataset) => (dataset.data || []).map((value) => Number(value) || 0))
            );

            if (valueScale) {
                const stepSize = maximumValue <= 10
                    ? 1
                    : Math.max(1, Math.ceil(maximumValue / 8));
                const previousCallback = valueScale.ticks?.callback;

                valueScale.beginAtZero = true;
                valueScale.min = 0;
                valueScale.ticks = {
                    ...(valueScale.ticks || {}),
                    precision: 0,
                    stepSize,
                    callback(value, index, ticks) {
                        if (!Number.isInteger(Number(value))) return '';
                        return typeof previousCallback === 'function'
                            ? previousCallback.call(this, value, index, ticks)
                            : Number(value).toLocaleString('id-ID');
                    },
                };
            }
        }
        // ST INTEGER REPORT AXIS END


        // ST PROFESSIONAL REPORT CHART BEGIN
        // Apply a consistent, presentation-only style to the report charts.
        config.options = config.options || {};
        config.options.responsive = true;
        config.options.maintainAspectRatio = false;
        config.options.layout = {
            ...(config.options.layout || {}),
            padding: { top: 4, right: 18, bottom: 8, left: 2, ...(config.options.layout?.padding || {}) },
        };
        config.options.animation = {
            duration: 420,
            easing: 'easeOutQuart',
            ...(config.options.animation || {}),
        };
        config.options.interaction = {
            mode: 'index',
            intersect: false,
            axis: config.options.indexAxis === 'y' ? 'y' : 'x',
            ...(config.options.interaction || {}),
        };
        config.options.plugins = config.options.plugins || {};

        // A compact, aligned legend with square keys and the app's Inter typography.
        config.options.plugins.legend = {
            display: true,
            position: 'top',
            align: 'start',
            labels: {
                usePointStyle: false,
                pointStyle: 'rect',
                boxWidth: 10,
                boxHeight: 10,
                padding: 18,
                color: '#52627a',
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '600' },
                ...(config.options.plugins.legend?.labels || {}),
            },
            ...(config.options.plugins.legend || {}),
        };

        // Tooltips show the actual dataset value, never a category index.
        config.options.plugins.tooltip = {
            enabled: true,
            mode: 'index',
            intersect: false,
            backgroundColor: 'rgb(23, 43, 77)',
            titleColor: '#ffffff',
            bodyColor: '#edf4ff',
            borderColor: 'rgba(255, 255, 255, 0.14)',
            borderWidth: 1,
            cornerRadius: 8,
            padding: 12,
            displayColors: true,
            boxPadding: 4,
            callbacks: {
                title(items) {
                    return items?.[0]?.label || '';
                },
                label(context) {
                    const value = Number(context.raw ?? 0);
                    return `${context.dataset.label}: ${value.toLocaleString('id-ID')} dokumen`;
                },
                labelColor(context) {
                    const color = context.dataset.backgroundColor;
                    return { borderColor: color, backgroundColor: color, borderWidth: 0 };
                },
            },
            ...(config.options.plugins.tooltip || {}),
        };

        if (config.type === 'bar') {
            const isHorizontal = config.options.indexAxis === 'y';
            config.options.indexAxis = isHorizontal ? 'y' : (config.options.indexAxis || 'x');
            config.options.borderRadius = 0;
            config.options.barPercentage = 0.76;
            config.options.categoryPercentage = 0.78;
            config.options.maxBarThickness = 16;
            config.options.datasets = config.options.datasets || {};
            config.options.scales = config.options.scales || {};

            (config.data.datasets || []).forEach((dataset) => {
                // Keep the grouped layout: each category gets its own separate bar.
                delete dataset.stack;
                dataset.borderRadius = 0;
                dataset.borderSkipped = false;
                dataset.borderWidth = 0;
                dataset.maxBarThickness = 16;
                dataset.barPercentage = 0.76;
                dataset.categoryPercentage = 0.78;
            });

            const valueAxis = isHorizontal ? 'x' : 'y';
            const categoryAxis = isHorizontal ? 'y' : 'x';
            const valueScale = config.options.scales[valueAxis] || (config.options.scales[valueAxis] = {});
            const categoryScale = config.options.scales[categoryAxis] || (config.options.scales[categoryAxis] = {});
            const numericValues = (config.data.datasets || []).flatMap((dataset) =>
                (dataset.data || []).map((value) => Number(value) || 0)
            );
            const maximumValue = Math.max(0, ...numericValues);
            const stepSize = maximumValue <= 10 ? 1 : Math.max(1, Math.ceil(maximumValue / 7));

            valueScale.beginAtZero = true;
            valueScale.min = 0;
            valueScale.stacked = false;
            valueScale.grace = '5%';
            valueScale.grid = {
                ...(valueScale.grid || {}),
                color: 'rgba(132, 151, 178, 0.18)',
                drawTicks: false,
                tickLength: 0,
            };
            valueScale.border = { ...(valueScale.border || {}), display: false };
            valueScale.ticks = {
                ...(valueScale.ticks || {}),
                color: '#7a879b',
                padding: 9,
                precision: 0,
                stepSize,
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 10, weight: '500' },
                callback(value) {
                    return Number.isInteger(Number(value))
                        ? Number(value).toLocaleString('id-ID')
                        : '';
                },
            };
            valueScale.title = {
                ...(valueScale.title || {}),
                display: true,
                text: 'Jumlah dokumen',
                color: '#7a879b',
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 10, weight: '600' },
                padding: { top: 6, bottom: 2 },
            };

            categoryScale.stacked = false;
            categoryScale.grid = {
                ...(categoryScale.grid || {}),
                display: false,
                drawTicks: false,
            };
            categoryScale.border = { ...(categoryScale.border || {}), display: false };
            categoryScale.ticks = {
                ...(categoryScale.ticks || {}),
                autoSkip: false,
                maxRotation: 0,
                minRotation: 0,
                padding: 12,
                color: '#53647c',
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '600' },
            };
        }
        // ST PROFESSIONAL REPORT CHART END
        // ST REFERENCE CHART DESIGN BEGIN
        if (config.type === 'bar') {
            // Orientation is explicitly provided by the Blade canvas:
            // Ringkasan = vertical grouped columns; unit comparison = horizontal bars.
            const requestedAxis = canvas.dataset.chartAxis || config.options.indexAxis || 'x';
            const isHorizontal = requestedAxis === 'y';
            config.options.indexAxis = isHorizontal ? 'y' : 'x';
            config.options.responsive = true;
            config.options.maintainAspectRatio = false;
            config.options.borderRadius = 0;
            config.options.barPercentage = isHorizontal ? 0.78 : 0.82;
            config.options.categoryPercentage = isHorizontal ? 0.76 : 0.72;
            config.options.maxBarThickness = isHorizontal ? 22 : 28;
            config.options.layout = {
                ...(config.options.layout || {}),
                padding: { top: 18, right: 18, bottom: 8, left: 8, ...(config.options.layout?.padding || {}) },
            };
            config.options.interaction = {
                mode: 'index',
                intersect: false,
                axis: isHorizontal ? 'y' : 'x',
                ...(config.options.interaction || {}),
            };

            // Use grouped (not stacked) series, matching the reference chart.
            (config.data.datasets || []).forEach((dataset) => {
                delete dataset.stack;
                dataset.borderRadius = 0;
                dataset.borderSkipped = false;
                dataset.borderWidth = 0;
                dataset.maxBarThickness = isHorizontal ? 22 : 28;
                dataset.barPercentage = isHorizontal ? 0.78 : 0.82;
                dataset.categoryPercentage = isHorizontal ? 0.76 : 0.72;
            });

            config.options.scales = config.options.scales || {};
            const valueAxis = isHorizontal ? 'x' : 'y';
            const categoryAxis = isHorizontal ? 'y' : 'x';
            Object.entries(config.options.scales).forEach(([, scale]) => {
                scale.stacked = false;
            });
            const valueScale = config.options.scales[valueAxis] || (config.options.scales[valueAxis] = {});
            const categoryScale = config.options.scales[categoryAxis] || (config.options.scales[categoryAxis] = {});
            const values = (config.data.datasets || []).flatMap((dataset) =>
                (dataset.data || []).map((value) => Number(value) || 0)
            );
            const maximumValue = Math.max(0, ...values);
            const stepSize = maximumValue <= 10 ? 1 : Math.max(1, Math.ceil(maximumValue / 7));

            valueScale.beginAtZero = true;
            valueScale.min = 0;
            valueScale.stacked = false;
            valueScale.grace = '8%';
            valueScale.grid = {
                ...(valueScale.grid || {}),
                display: true,
                color: 'rgba(112, 136, 168, 0.17)',
                drawTicks: false,
                tickLength: 0,
            };
            valueScale.border = { ...(valueScale.border || {}), display: false };
            valueScale.ticks = {
                ...(valueScale.ticks || {}),
                color: '#738198',
                padding: 9,
                precision: 0,
                stepSize,
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '500' },
                callback(value) {
                    return Number.isInteger(Number(value)) ? Number(value).toLocaleString('id-ID') : '';
                },
            };
            valueScale.title = {
                ...(valueScale.title || {}),
                display: true,
                text: 'Jumlah dokumen',
                color: '#64748b',
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '600' },
                padding: { top: 5, bottom: 3 },
            };

            categoryScale.stacked = false;
            categoryScale.grid = {
                ...(categoryScale.grid || {}),
                display: false,
                drawTicks: false,
            };
            categoryScale.border = { ...(categoryScale.border || {}), display: false };
            categoryScale.ticks = {
                ...(categoryScale.ticks || {}),
                autoSkip: isHorizontal,
                maxTicksLimit: 14,
                maxRotation: isHorizontal ? 0 : 25,
                minRotation: 0,
                padding: isHorizontal ? 8 : 10,
                color: '#52627a',
                font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '600' },
                callback(value, index, ticks) {
                    const label = this.getLabelForValue(value);
                    if (isHorizontal || typeof label !== 'string' || label.length <= 19) return label;
                    return `${label.slice(0, 17)}…`;
                },
            };

            config.options.plugins = config.options.plugins || {};
            config.options.plugins.legend = {
                display: true,
                position: 'bottom',
                align: 'center',
                labels: {
                    usePointStyle: false,
                    pointStyle: 'rect',
                    boxWidth: 11,
                    boxHeight: 11,
                    padding: 18,
                    color: '#52627a',
                    font: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '600' },
                },
            };
            config.options.plugins.tooltip = {
                enabled: true,
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgb(23, 43, 77)',
                titleColor: '#ffffff',
                bodyColor: '#edf4ff',
                borderColor: 'rgba(255,255,255,0.14)',
                borderWidth: 1,
                cornerRadius: 7,
                padding: 11,
                displayColors: true,
                boxPadding: 4,
                titleFont: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 12, weight: '700' },
                bodyFont: { family: 'Inter, ui-sans-serif, system-ui, sans-serif', size: 11, weight: '500' },
                callbacks: {
                    title(items) { return items?.[0]?.label || ''; },
                    label(context) {
                        const value = Number(context.raw ?? 0);
                        return `${context.dataset.label || 'Dokumen'}: ${value.toLocaleString('id-ID')} dokumen`;
                    },
                },
            };

            // Display positive values on bars; hide zero labels to keep the chart clean.
            const valueLabelsPlugin = {
                id: 'stReferenceValueLabels',
                afterDatasetsDraw(chart) {
                    const context = chart.ctx;
                    context.save();
                    context.font = '600 10px Inter, ui-sans-serif, system-ui, sans-serif';
                    context.textBaseline = 'middle';

                    chart.data.datasets.forEach((dataset, datasetIndex) => {
                        const meta = chart.getDatasetMeta(datasetIndex);
                        if (meta.hidden) return;

                        meta.data.forEach((bar, dataIndex) => {
                            const value = Number(dataset.data?.[dataIndex] ?? 0);
                            if (!Number.isFinite(value) || value <= 0) return;

                            const text = value.toLocaleString('id-ID');
                            const span = isHorizontal
                                ? Math.abs(bar.x - bar.base)
                                : Math.abs(bar.base - bar.y);
                            const inside = span >= (isHorizontal ? 30 : 22);

                            if (isHorizontal) {
                                context.textAlign = inside ? 'right' : 'left';
                                context.fillStyle = inside ? '#ffffff' : '#344256';
                                context.fillText(text, inside ? bar.x - 6 : bar.x + 6, bar.y);
                            } else {
                                context.textAlign = 'center';
                                context.fillStyle = inside ? '#ffffff' : '#344256';
                                context.fillText(text, bar.x, inside ? (bar.y + bar.base) / 2 : bar.y - 9);
                            }
                        });
                    });

                    context.restore();
                },
            };
            config.plugins = [
                ...(config.plugins || []).filter((plugin) => plugin?.id !== 'stReferenceValueLabels'),
                valueLabelsPlugin,
            ];
        }
        // ST REFERENCE CHART DESIGN END
        new Chart(canvas, config);
    });
};

document.addEventListener('DOMContentLoaded', initializeStReportCharts);


// Modal konfirmasi pengarsipan Tenant dan Office Boy.
const stConfirmedForms = new WeakSet();

let stConfirmationModal = null;
let stPendingForm = null;
let stPendingSubmitter = null;
let stPreviousFocus = null;
let stPreviousBodyOverflow = '';

const closeStConfirmationModal = () => {
    if (!stConfirmationModal) return;

    stConfirmationModal.classList.add('hidden');
    stConfirmationModal.classList.remove('flex');

    document.body.style.overflow = stPreviousBodyOverflow;

    const previousFocus = stPreviousFocus;

    stPendingForm = null;
    stPendingSubmitter = null;
    stPreviousFocus = null;

    if (previousFocus instanceof HTMLElement && previousFocus.isConnected) {
        previousFocus.focus();
    }
};

const createStConfirmationModal = () => {
    if (stConfirmationModal) return stConfirmationModal;

    const modal = document.createElement('div');

    modal.dataset.stConfirmationModal = 'true';

    modal.className =
        'fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-[2px]';

    modal.innerHTML = `
        <div
            role="dialog"
            aria-modal="true"
            aria-labelledby="st-confirmation-title"
            aria-describedby="st-confirmation-message st-confirmation-note"
            class="w-full max-w-md overflow-hidden rounded-[18px] border border-slate-200 bg-white shadow-2xl"
        >
            <div class="px-6 pt-7 sm:px-7">
                <div class="flex items-start gap-4">
                    <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl border border-red-100 bg-red-50 text-red-600">
                        <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M3 6h18"></path>
                        <path d="M8 6V4h8v2"></path>
                        <path d="M19 6l-1 14H6L5 6"></path>
                        <path d="M10 11v5"></path>
                        <path d="M14 11v5"></path>
                    </svg>
                    </div>

                    <div class="min-w-0 flex-1 pt-0.5">
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-red-600">
                            Konfirmasi Pengarsipan
                        </p>

                        <h2
                            id="st-confirmation-title"
                            class="mt-2 text-lg font-bold tracking-tight text-slate-800"
                        >
                            Data akan diarsipkan?
                        </h2>
                    </div>
                </div>

                <p
                    id="st-confirmation-message"
                    data-st-confirmation-message
                    class="mt-5 text-sm leading-7 text-slate-600"
                ></p>

                <div class="mt-4 flex items-start gap-3 rounded-xl border border-red-100 bg-red-50/80 p-4">
                    <svg
                        class="mt-0.5 shrink-0 text-red-600"
                        xmlns="http://www.w3.org/2000/svg"
                        width="19"
                        height="19"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>

                    <p
                        id="st-confirmation-note"
                        class="text-xs leading-5 text-red-900"
                    >
                        Setelah dikonfirmasi, data akan dipindahkan ke arsip dan tidak lagi ditampilkan pada daftar aktif.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 px-6 pb-7 sm:flex-row sm:justify-end sm:px-7">
                <button
                    type="button"
                    data-st-confirmation-cancel
                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-600 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300"
                >
                    Batal
                </button>

                <button
                    type="button"
                    data-st-confirmation-accept
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="17"
                        height="17"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m5 12 4 4L19 6"></path>
                    </svg>
                    Ya, Arsipkan
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    stConfirmationModal = modal;

    modal.querySelector('[data-st-confirmation-cancel]')
        .addEventListener('click', closeStConfirmationModal);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeStConfirmationModal();
        }
    });

    modal.querySelector('[data-st-confirmation-accept]')
        .addEventListener('click', () => {
            const form = stPendingForm;
            const submitter = stPendingSubmitter;

            closeStConfirmationModal();

            if (!(form instanceof HTMLFormElement) || !form.isConnected) {
                return;
            }

            stConfirmedForms.add(form);

            if (
                submitter instanceof HTMLElement &&
                submitter.form === form
            ) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
        });

    document.addEventListener('keydown', (event) => {
        if (!stConfirmationModal ||
            stConfirmationModal.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeStConfirmationModal();
            return;
        }

        if (event.key === 'Tab') {
            const buttons = stConfirmationModal.querySelectorAll(
                'button:not([disabled])'
            );

            const first = buttons[0];
            const last = buttons[buttons.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    return modal;
};

const openStConfirmationModal = (message, form, submitter) => {
    const modal = createStConfirmationModal();

    stPendingForm = form;
    stPendingSubmitter = submitter;

    stPreviousFocus =
        document.activeElement instanceof HTMLElement
            ? document.activeElement
            : null;

    stPreviousBodyOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';

    // Pesan dinamis dimasukkan sebagai teks untuk mencegah Stored XSS.
    modal.querySelector('[data-st-confirmation-message]').textContent = message;

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    modal.querySelector('[data-st-confirmation-cancel]').focus();
};

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement)) return;

    // Izinkan submit ulang setelah pengguna menyetujui modal.
    if (stConfirmedForms.has(form)) {
        stConfirmedForms.delete(form);
        return;
    }

    const message = form.dataset.confirm;

    if (!message) return;

    event.preventDefault();

    openStConfirmationModal(message, form, event.submitter);
});


// Cegah klik ganda pada form pencatatan kiriman.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (
        !(form instanceof HTMLFormElement) ||
        !form.classList.contains('st-incoming-create-form') ||
        event.defaultPrevented
    ) {
        return;
    }

    if (form.dataset.submitting === '1') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = '1';
    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.disabled = true;
    });
});

// Pulihkan tombol bila halaman dimuat ulang dari cache tombol "Kembali".
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;

    document.querySelectorAll('.st-incoming-create-form').forEach((form) => {
        delete form.dataset.submitting;
        form.querySelectorAll('button[type="submit"]').forEach((button) => {
            button.disabled = false;
        });
    });
});
