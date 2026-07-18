@extends('layouts.app')

@section('content')
    <section class="card panel">
        <div class="panel-header">
            <span class="badge">{{ $experiment->category }}</span>
            <h1>{{ $experiment->name }}</h1>
            <p class="panel-lead">{{ $experiment->description }}</p>
        </div>

        <div class="kpi-grid">
            <div class="metric">
                <strong>{{ count($experiment->variables) }}</strong>
                <span>Interactive variables</span>
            </div>
            <div class="metric">
                <strong>{{ count($experiment->instructions) }}</strong>
                <span>Guided steps</span>
            </div>
            <div class="metric">
                <strong>Real-time</strong>
                <span>Live calculation results</span>
            </div>
        </div>
    </section>

    <div class="grid grid-2" style="margin-top: 24px;">
        <section class="card prose">
            <div>
                <h2 class="section-title">Experiment details</h2>
                <p>{{ $experiment->summary }}</p>
            </div>

            <div>
                <h3 style="margin-bottom: 12px;">What to do</h3>
                <ul>
                    @foreach ($experiment->instructions as $instruction)
                        <li>{{ $instruction }}</li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 style="margin-bottom: 12px;">Science notes</h3>
                <p>These simulations reinforce key lab concepts without the equipment or safety barriers of a physical classroom.</p>
            </div>
        </section>

        <section class="card control-box" id="control-panel">
            <h2 class="section-title">Adjust inputs</h2>
            <div class="variable-control">
                @foreach ($experiment->variables as $variable)
                    <div class="control-box" id="control-{{ $variable['name'] }}">
                        <label for="{{ $variable['name'] }}">
                            {{ $variable['label'] }}
                            <span id="{{ $variable['name'] }}-value"></span>
                        </label>

                        <div class="control-input-row" style="display:grid;gap:12px;grid-template-columns: minmax(140px, 160px) minmax(180px, 1fr) minmax(120px, 140px); align-items:center;">
                            <select id="{{ $variable['name'] }}-mode" class="input-mode" aria-label="Input mode for {{ $variable['label'] }}">
                                <option value="range">Slider</option>
                                <option value="custom">Custom</option>
                            </select>

                            <div style="display:grid;gap:10px;">
                                <input
                                    id="{{ $variable['name'] }}"
                                    type="{{ $variable['type'] }}"
                                    min="{{ $variable['min'] }}"
                                    max="{{ $variable['max'] }}"
                                    step="{{ $variable['step'] }}"
                                    value="{{ $variable['default'] }}"
                                    data-input-mode="range"
                                />
                                <input
                                    id="{{ $variable['name'] }}-custom"
                                    type="number"
                                    class="custom-input"
                                    min="{{ $variable['min'] }}"
                                    max="{{ $variable['max'] }}"
                                    step="{{ $variable['step'] }}"
                                    value="{{ $variable['default'] }}"
                                    data-input-mode="custom"
                                    hidden
                                    placeholder="Enter a custom value"
                                />
                            </div>

                            <select id="{{ $variable['name'] }}-unit" class="unit-select" aria-label="Unit for {{ $variable['label'] }}">
                                <option value="{{ $variable['unit'] }}">{{ $variable['unit'] }}</option>
                            </select>
                        </div>

                        <div class="limit-controls" style="display:grid;gap:10px; margin-top: 10px;">
                            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                <label style="display:grid;gap:4px;font-size:0.92rem;">
                                    Min limit
                                    <input
                                        id="{{ $variable['name'] }}-min"
                                        type="number"
                                        value="{{ $variable['min'] }}"
                                        step="{{ $variable['step'] }}"
                                        style="width:100%;"
                                    />
                                </label>
                                <label style="display:grid;gap:4px;font-size:0.92rem;">
                                    Max limit
                                    <input
                                        id="{{ $variable['name'] }}-max"
                                        type="number"
                                        value="{{ $variable['max'] }}"
                                        step="{{ $variable['step'] }}"
                                        style="width:100%;"
                                    />
                                </label>
                            </div>
                            <small>Use the slider, or select custom to type any value. Adjust the min/max limits to extend the range.</small>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="display:flex;gap:14px;flex-wrap:wrap;">
                <button class="button" id="calculate">Calculate</button>
                <button class="link-button" id="randomize">Randomize values</button>
            </div>
        </section>
    </div>

    <section class="result-card" style="margin-top: 24px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <h2 class="section-title" style="margin-bottom: 8px;">Live results</h2>
                <p class="muted">The simulation uses safe browser-side calculations to demonstrate science formulas instantly.</p>
            </div>
            <a class="link-button" href="{{ route('home') }}">Return to gallery</a>
        </div>

        <div id="result-output">
            <strong>Result</strong>
            <p id="result-text">Use the controls to update experiment values and see the outcomes change live.</p>
        </div>

        <div class="visualization-panel">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap; margin-bottom: 12px;">
                <span class="section-title" style="margin:0;">Visualization</span>
                <span class="muted">Dynamic preview updates after each calculation.</span>
            </div>
            <div id="visualization-container" class="visualization-area">
                <div class="visualization-placeholder">Run a calculation to see a live visualization of the experiment here.</div>
            </div>
        </div>

        <div class="code-block" id="formula-block">Formula will appear here after calculation.</div>
    </section>

    <script id="experiment-data" type="application/json" style="display:none;">{!! json_encode($experiment) !!}</script>

    <script>
        const experiment = JSON.parse(document.getElementById('experiment-data').textContent);
        const variables = experiment.variables || [];
        const formulaMap = {
            'chemical-reaction-rate': function(values) {
                const concentration = parseFloat(values.concentration);
                const temperature = parseFloat(values.temperature);
                const rate = 0.12 * concentration * Math.exp(0.03 * temperature);
                const completion = 120 / Math.max(rate, 0.1);
                const strength = clamp01(rate / 4);
                return {
                    result: `Reaction rate ≈ ${rate.toFixed(2)} units/s\nCompletion time ≈ ${completion.toFixed(1)} s`,
                    formula: `Rate = k × [A] × e^(0.03T)\nWhere k=0.12, [A]=${concentration} mol/L, T=${temperature} °C`,
                    visualization: barVisualization('Reaction strength', strength, `${(strength * 100).toFixed(0)}%`, '#f97316', '#f43f5e'),
                };
            },
            'ohms-law-circuit': function(values) {
                const voltage = parseFloat(values.voltage);
                const resistance = parseFloat(values.resistance);
                const current = voltage / Math.max(resistance, 0.1);
                const power = voltage * current;
                return {
                    result: `Current = ${current.toFixed(2)} A\nPower = ${power.toFixed(2)} W`,
                    formula: `I = V/R\nP = V × I\nVoltage: ${voltage} V\nResistance: ${resistance} Ω`,
                    visualization: `${barVisualization('Current', clamp01(current / 5), `${current.toFixed(2)} A`, '#0ea5e9', '#2563eb')}${barVisualization('Power', clamp01(power / 60), `${power.toFixed(2)} W`, '#38bdf8', '#0f766e')}`,
                };
            },
            'projectile-motion': function(values) {
                const speed = parseFloat(values.speed);
                const angle = parseFloat(values.angle) * Math.PI / 180;
                const gravity = 9.81;
                const range = (Math.pow(speed, 2) * Math.sin(2 * angle)) / gravity;
                const height = (Math.pow(speed, 2) * Math.pow(Math.sin(angle), 2)) / (2 * gravity);
                const points = Array.from({length: 10}, (_, i) => {
                    const t = i / 9;
                    return [t * range, height * Math.sin(Math.PI * t)];
                });
                return {
                    result: `Range ≈ ${range.toFixed(1)} m\nMax height ≈ ${height.toFixed(1)} m`,
                    formula: `Range = v² sin(2θ) / g\nHeight = v² sin²(θ) / (2g)`,
                    visualization: `<div class="vis-plot-label">Trajectory preview</div>${curveSvg(points, '#4338ca')}`,
                };
            },
            'thermal-expansion': function(values, selectedUnits) {
                const length = parseFloat(values.initial_length);
                const tempChange = parseFloat(values.temperature_change);
                const alpha = 0.000012;
                const finalLength = length * (1 + alpha * tempChange);
                const expansion = finalLength - length;
                const ratio = clamp01(expansion / length * 10);
                const fmtLength = formatValue('initial_length', finalLength, selectedUnits);
                const fmtExpansion = formatValue('initial_length', expansion, selectedUnits);
                return {
                    result: `New length ≈ ${fmtLength}\nExpansion = ${fmtExpansion}`,
                    formula: `ΔL = α L ΔT\nα = ${alpha} /°C\nΔT = ${tempChange.toFixed(1)} °C`,
                    visualization: `${barVisualization('Expansion ratio', ratio, `${((expansion) * 100).toFixed(2)}%`, '#fb7185', '#f97316')}<div class="vis-note">Original length vs expanded length visualized.</div><div class="vis-layers"><div class="vis-layer vis-layer-base" style="width:${Math.max(30, (length / 5) * 100)}%"></div><div class="vis-layer vis-layer-top" style="width:${Math.max(30, (finalLength / 5) * 100)}%"></div></div>`,
                };
            },
            'hookes-law': function(values) {
                const force = parseFloat(values.force);
                const k = parseFloat(values.k);
                const displacement = force / Math.max(k, 0.0001);
                const energy = 0.5 * k * Math.pow(displacement, 2);
                return {
                    result: `Displacement ≈ ${displacement.toFixed(3)} m\nStored energy ≈ ${energy.toFixed(3)} J`,
                    formula: `F = k x\nx = F / k\nU = 1/2 k x²\nF=${force} N, k=${k} N/m`,
                    visualization: `${barVisualization('Displacement', clamp01(displacement / 0.5), `${displacement.toFixed(3)} m`, '#818cf8', '#4f46e5')}`,
                };
            },
            'lens-optics': function(values) {
                const f = parseFloat(values.focal_length);
                const do_ = parseFloat(values.object_distance);
                let di = null;
                if (Math.abs(1/f - 1/do_) > 1e-9) {
                    di = 1 / (1/f - 1/do_);
                }
                const m = di ? Math.abs(di / do_) : null;
                const focus = Math.max(20, Math.min(80, (f / 1.0) * 36));
                const objectPos = Math.max(10, Math.min(70, (do_ / 5) * 60));
                const imagePos = di ? Math.max(10, Math.min(90, (Math.abs(di) / 10) * 80)) : 90;
                return {
                    result: di ? `Image distance ≈ ${di.toFixed(3)} m\nMagnification ≈ ${m.toFixed(3)}` : 'Image is at infinity or undefined for these values',
                    formula: `1/f = 1/do + 1/di\nMagnification = |di/do|\nf=${f} m, do=${do_} m`,
                    visualization: `<div class="vis-plot-label">Lens ray approximation</div><svg viewBox="0 0 320 140" class="vis-svg"><rect x="0" y="0" width="320" height="140" fill="#eef2ff" rx="18"/><line x1="160" y1="16" x2="160" y2="124" stroke="#4338ca" stroke-width="4"/><line x1="${objectPos}" y1="120" x2="160" y2="32" stroke="#f97316" stroke-width="3"/><line x1="${objectPos}" y1="120" x2="160" y2="108" stroke="#f97316" stroke-width="3"/><line x1="160" y1="32" x2="${imagePos}" y2="22" stroke="#22c55e" stroke-width="3"/><line x1="160" y1="108" x2="${imagePos}" y2="118" stroke="#22c55e" stroke-width="3"/></svg><div class="vis-note">Blue line is lens center, orange is object rays, green is image rays.</div>`,
                };
            },
            'energy-conservation': function(values) {
                const m = parseFloat(values.mass);
                const h = parseFloat(values.height);
                const g = 9.81;
                const potential = m * g * h;
                const v = Math.sqrt(2 * g * h);
                const kinetic = 0.5 * m * v * v;
                const ratio = kinetic / Math.max(potential, 1);
                return {
                    result: `Potential energy = ${potential.toFixed(3)} J\nVelocity at bottom ≈ ${v.toFixed(3)} m/s\nKinetic energy = ${kinetic.toFixed(3)} J`,
                    formula: `PE = m g h\nKE = 1/2 m v²\nConservation: PE_initial ≈ KE_bottom`,
                    visualization: `${barVisualization('Potential energy', clamp01(potential / 500), `${potential.toFixed(1)} J`, '#8b5cf6', '#6366f1')}${barVisualization('Kinetic energy', clamp01(kinetic / 500), `${kinetic.toFixed(1)} J`, '#38bdf8', '#0ea5e9')}<div class="vis-note">Energy is exchanged between height and motion.</div>`,
                };
            },
            'ph-strong-acid': function(values) {
                const conc = parseFloat(values.concentration);
                if (!conc || conc <= 0) {
                    return { result: 'Invalid concentration', formula: 'Concentration must be > 0', visualization: '' };
                }
                const pH = -Math.log10(conc);
                const ratio = clamp01(pH / 14);
                return {
                    result: `pH ≈ ${pH.toFixed(2)}`,
                    formula: `pH = -log10([H+])\n[H+] = ${conc} mol/L`,
                    visualization: `${barVisualization('pH level', ratio, `${pH.toFixed(2)}`, '#fb7185', '#4338ca')}<div class="vis-note">Low values are acidic; higher values are closer to neutral.</div>`,
                };
            },
            'molarity-calculator': function(values) {
                const mass = parseFloat(values.mass);
                const molar = parseFloat(values.molar_mass);
                const vol = parseFloat(values.volume);
                if (!molar || !vol || molar <= 0 || vol <= 0) {
                    return { result: 'Invalid input', formula: 'Molar mass and volume must be > 0', visualization: '' };
                }
                const moles = mass / molar;
                const M = moles / vol;
                const fill = clamp01(M / 5);
                return {
                    result: `Molarity = ${M.toFixed(3)} mol/L`,
                    formula: `M = (mass / molar_mass) / volume\nmass=${mass} g, M_w=${molar} g/mol, V=${vol} L`,
                    visualization: `<div class="vis-plot-label">Solution concentration</div><div class="vis-beaker"><div class="vis-liquids" style="height:${Math.max(20, fill * 90)}%"></div></div>`,
                };
            },
            'capacitor-discharge': function(values) {
                const c_uF = parseFloat(values.capacitance);
                const R = parseFloat(values.resistance);
                const V0 = parseFloat(values.initial_voltage);
                const C = (c_uF || 0) * 1e-6;
                const tau = R * C;
                const v1 = V0 * Math.exp(-1);
                const points = Array.from({length: 10}, (_, i) => {
                    const t = i / 9;
                    return [t * tau * 3, V0 * Math.exp(-t * 3)];
                });
                return {
                    result: `τ = ${tau.toExponential(3)} s\nV(τ) ≈ ${v1.toFixed(3)} V`,
                    formula: `τ = R C\nV(t) = V0 e^{-t/τ}\nR=${R} Ω, C=${c_uF} µF`,
                    visualization: `<div class="vis-plot-label">Discharge curve</div>${curveSvg(points, '#2563eb')}<div class="vis-note">Voltage decays toward zero over a few time constants.</div>`,
                };
            },
        };

        function updateValueLabels() {
            variables.forEach(variable => {
                const slider = document.getElementById(variable.name);
                const custom = document.getElementById(variable.name + '-custom');
                const label = document.getElementById(variable.name + '-value');
                const unitSelect = document.getElementById(variable.name + '-unit');
                if (!label) return;
                const activeInput = custom && !custom.hidden ? custom : slider;
                const unit = unitSelect ? ` ${unitSelect.value}` : (variable.unit ? ` ${variable.unit}` : '');
                label.textContent = `${activeInput ? activeInput.value : ''}${unit}`;
            });
        }

        function getCurrentValues() {
            return variables.reduce((state, variable) => {
                const input = document.getElementById(variable.name);
                const unitSelect = document.getElementById(variable.name + '-unit');
                if (!input) {
                    state[variable.name] = null;
                    return state;
                }
                const value = parseFloat(input.value);
                const selectedUnit = unitSelect ? unitSelect.value : variable.unit;
                state[variable.name] = isFinite(value) ? toBaseValue(variable, value, selectedUnit) : null;
                return state;
            }, {});
        }

        function getSelectedUnits() {
            return variables.reduce((state, variable) => {
                const select = document.getElementById(variable.name + '-unit');
                if (select) state[variable.name] = select.value;
                return state;
            }, {});
        }

        const unitPresets = {
            'm': [
                { label: 'm', factor: 1 },
                { label: 'cm', factor: 0.01 },
                { label: 'km', factor: 1000 },
            ],
            'm/s': [
                { label: 'm/s', factor: 1 },
                { label: 'km/h', factor: 0.2777777778 },
            ],
            'kg': [
                { label: 'kg', factor: 1 },
                { label: 'g', factor: 0.001 },
            ],
            'g': [
                { label: 'g', factor: 1 },
                { label: 'kg', factor: 1000 },
            ],
            'L': [
                { label: 'L', factor: 1 },
                { label: 'mL', factor: 0.001 },
            ],
            'V': [
                { label: 'V', factor: 1 },
                { label: 'mV', factor: 0.001 },
            ],
            'Ω': [
                { label: 'Ω', factor: 1 },
                { label: 'kΩ', factor: 1000 },
            ],
            'N': [
                { label: 'N', factor: 1 },
                { label: 'kN', factor: 1000 },
            ],
            'µF': [
                { label: 'µF', factor: 1 },
                { label: 'nF', factor: 1000 },
            ],
            'mol/L': [
                { label: 'mol/L', factor: 1 },
            ],
            'g/mol': [
                { label: 'g/mol', factor: 1 },
            ],
            '°C': [
                { label: '°C', factor: 1 },
            ],
            'N/m': [
                { label: 'N/m', factor: 1 },
            ],
        };

        function unitKey(unit) {
            const normalized = unit.toLowerCase();
            if (normalized.includes('m/s')) return 'm/s';
            if (normalized.includes('km/h')) return 'm/s';
            if (normalized.includes('kg')) return 'kg';
            if (normalized === 'g') return 'g';
            if (normalized === 'l' || normalized.includes('l') && !normalized.includes('mol')) return 'L';
            if (normalized.includes('v') && !normalized.includes('/') && !normalized.includes('mol')) return 'V';
            if (normalized.includes('ω') || normalized.includes('ohm')) return 'Ω';
            if (normalized.includes('µf') || normalized.includes('uf')) return 'µF';
            if (normalized.includes('mol/l')) return 'mol/L';
            if (normalized.includes('g/mol')) return 'g/mol';
            if (normalized.includes('°c') || normalized.includes('c')) return '°C';
            if (normalized.includes('n/m') || normalized.includes('n/m')) return 'N/m';
            if (normalized === 'n') return 'N';
            if (normalized.includes('m') && !normalized.includes('cm') && !normalized.includes('km') && !normalized.includes('m/s') && !normalized.includes('mm')) return 'm';
            return unit;
        }

        function getUnitOptions(variable) {
            const key = unitKey(variable.unit);
            return unitPresets[key] || [{ label: variable.unit, factor: 1 }];
        }

        function getSelectedUnit(variable) {
            const select = document.getElementById(variable.name + '-unit');
            return select ? select.value : variable.unit;
        }

        function getUnitFactor(variable, unit) {
            const options = getUnitOptions(variable);
            const match = options.find(option => option.label === unit);
            return match ? match.factor : 1;
        }

        function toBaseValue(variable, value, unit) {
            const factor = getUnitFactor(variable, unit);
            return parseFloat(value) * factor;
        }

        function fromBaseValue(variable, baseValue, unit) {
            const factor = getUnitFactor(variable, unit);
            return parseFloat(baseValue) / factor;
        }

        function formatValue(variableName, baseValue, selectedUnits) {
            const variable = variables.find(v => v.name === variableName);
            if (!variable) return `${baseValue}`;
            const unit = selectedUnits && selectedUnits[variableName] ? selectedUnits[variableName] : variable.unit;
            const display = fromBaseValue(variable, baseValue, unit);
            const decimals = display % 1 === 0 ? 2 : 2;
            return `${Number(display.toFixed(decimals))} ${unit}`;
        }

        function populateUnitSelect(variable) {
            const select = document.getElementById(variable.name + '-unit');
            if (!select) return;
            const options = getUnitOptions(variable);
            select.innerHTML = '';
            options.forEach(option => {
                const el = document.createElement('option');
                el.value = option.label;
                el.textContent = option.label;
                select.appendChild(el);
            });
            const defaultIndex = options.findIndex(option => option.label === variable.unit);
            if (defaultIndex >= 0) select.selectedIndex = defaultIndex;
            select.dataset.previousUnit = variable.unit;
        }

        function syncInputValue(variable, value, unit) {
            const slider = document.getElementById(variable.name);
            const custom = document.getElementById(variable.name + '-custom');
            const currentUnit = unit || getSelectedUnit(variable);
            const newValue = parseFloat(value);
            if (!isFinite(newValue)) return;

            const minInput = document.getElementById(variable.name + '-min');
            const maxInput = document.getElementById(variable.name + '-max');
            const min = parseFloat(minInput.value);
            const max = parseFloat(maxInput.value);
            const clamped = Math.min(Math.max(newValue, min), max);

            if (slider) {
                slider.min = min;
                slider.max = max;
                slider.value = clamped;
            }
            if (custom) {
                custom.min = min;
                custom.max = max;
                custom.value = clamped;
            }
            updateValueLabels();
        }

        function setInputMode(variable, mode) {
            const slider = document.getElementById(variable.name);
            const custom = document.getElementById(variable.name + '-custom');
            const modeSelector = document.getElementById(variable.name + '-mode');
            if (!slider || !custom || !modeSelector) return;

            modeSelector.value = mode;
            if (mode === 'custom') {
                slider.hidden = true;
                custom.hidden = false;
                custom.focus();
            } else {
                slider.hidden = false;
                custom.hidden = true;
            }
        }

        function updateLimits(variable) {
            const minInput = document.getElementById(variable.name + '-min');
            const maxInput = document.getElementById(variable.name + '-max');
            const slider = document.getElementById(variable.name);
            const custom = document.getElementById(variable.name + '-custom');
            const unitSelect = document.getElementById(variable.name + '-unit');
            if (!minInput || !maxInput || !slider || !custom || !unitSelect) return;

            const selectedUnit = unitSelect.value;
            let min = parseFloat(minInput.value);
            let max = parseFloat(maxInput.value);
            if (!isFinite(min)) min = parseFloat(variable.min);
            if (!isFinite(max)) max = parseFloat(variable.max);
            if (min >= max) {
                max = min + (parseFloat(variable.step) || 1);
                maxInput.value = max;
            }

            slider.min = min;
            slider.max = max;
            custom.min = min;
            custom.max = max;
            syncInputValue(variable, slider.value || custom.value, selectedUnit);
        }

        function renderVisualization(html) {
            const viz = document.getElementById('visualization-container');
            if (!viz) return;
            viz.innerHTML = html || '<div class="visualization-placeholder">Run a calculation to see a live visualization of the experiment here.</div>';
        }

        function displayResult(resultData) {
            const resultText = document.getElementById('result-text');
            const formulaBlock = document.getElementById('formula-block');
            resultText.textContent = resultData.result;
            formulaBlock.textContent = resultData.formula;
            renderVisualization(resultData.visualization);
        }

        function clamp01(value) {
            return Math.max(0, Math.min(1, value));
        }

        function barVisualization(label, ratio, value, color1, color2) {
            const fill = clamp01(ratio) * 100;
            return `
                <div class="vis-row">
                    <div class="vis-label">${label}</div>
                    <div class="vis-bar-wrap">
                        <div class="vis-bar">
                            <div class="vis-bar-fill" style="width:${fill}%; background: linear-gradient(90deg, ${color1}, ${color2});"></div>
                        </div>
                        <div class="vis-bar-value">${value}</div>
                    </div>
                </div>
            `;
        }

        function curveSvg(points, color) {
            const width = 320;
            const height = 140;
            const maxX = Math.max(...points.map(p => p[0]));
            const maxY = Math.max(...points.map(p => p[1]));
            const minY = Math.min(...points.map(p => p[1]));
            const yRange = maxY - minY || 1;
            const path = points.map((point, index) => {
                const x = (point[0] / maxX) * (width - 28) + 14;
                const y = height - ((point[1] - minY) / yRange) * (height - 24) - 12;
                return `${index === 0 ? 'M' : 'L'} ${x} ${y}`;
            }).join(' ');

            return `
                <svg viewBox="0 0 ${width} ${height}" aria-hidden="true">
                    <rect x="0" y="0" width="${width}" height="${height}" rx="18" fill="#eef2ff" />
                    <path d="${path}" fill="none" stroke="${color}" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            `;
        }

        function calculate() {
            const values = getCurrentValues();
            const selectedUnits = getSelectedUnits();
            const formula = formulaMap[experiment.slug];
            if (!formula) {
                displayResult({result: 'No formula available for this experiment.', formula: 'Please select a supported experiment.'});
                return;
            }
            displayResult(formula(values, selectedUnits));
        }

        function randomize() {
            variables.forEach(variable => {
                const input = document.getElementById(variable.name);
                const minInput = document.getElementById(variable.name + '-min');
                const maxInput = document.getElementById(variable.name + '-max');
                if (!input || !minInput || !maxInput) return;
                const min = parseFloat(minInput.value);
                const max = parseFloat(maxInput.value);
                const step = parseFloat(variable.step) || 1;
                const count = Math.max(1, Math.floor((max - min) / step + 1));
                const randomStep = Math.floor(Math.random() * count);
                const decimals = (String(step).split('.')[1] || '').length;
                const value = (min + randomStep * step).toFixed(decimals);
                input.value = value;
                const custom = document.getElementById(variable.name + '-custom');
                if (custom) custom.value = value;
            });
            updateValueLabels();
        }

        document.addEventListener('DOMContentLoaded', function () {
            variables.forEach(variable => {
                const slider = document.getElementById(variable.name);
                const custom = document.getElementById(variable.name + '-custom');
                const modeSelector = document.getElementById(variable.name + '-mode');
                const minInput = document.getElementById(variable.name + '-min');
                const maxInput = document.getElementById(variable.name + '-max');

                const unitSelect = document.getElementById(variable.name + '-unit');

                if (modeSelector) {
                    modeSelector.addEventListener('change', function () {
                        setInputMode(variable, this.value);
                    });
                }

                if (unitSelect) {
                    unitSelect.addEventListener('change', function () {
                        const oldUnit = this.dataset.previousUnit || variable.unit;
                        const selected = this.value;
                        const currentValue = modeSelector && modeSelector.value === 'custom' ? custom.value : slider.value;
                        const base = toBaseValue(variable, currentValue, oldUnit);
                        const converted = fromBaseValue(variable, base, selected);
                        const formatted = Number(converted.toFixed(2));
                        if (slider) slider.value = formatted;
                        if (custom) custom.value = formatted;

                        const minValue = parseFloat(minInput.value);
                        const maxValue = parseFloat(maxInput.value);
                        if (isFinite(minValue)) {
                            minInput.value = Number(fromBaseValue(variable, toBaseValue(variable, minValue, oldUnit), selected).toFixed(2));
                        }
                        if (isFinite(maxValue)) {
                            maxInput.value = Number(fromBaseValue(variable, toBaseValue(variable, maxValue, oldUnit), selected).toFixed(2));
                        }

                        this.dataset.previousUnit = selected;
                        updateValueLabels();
                    });
                }

                if (slider) {
                    slider.addEventListener('input', function () {
                        if (modeSelector && modeSelector.value === 'range') {
                            syncInputValue(variable, this.value);
                        }
                    });
                }

                if (custom) {
                    custom.addEventListener('input', function () {
                        if (modeSelector && modeSelector.value === 'custom') {
                            syncInputValue(variable, this.value);
                        }
                    });
                }

                if (minInput) {
                    minInput.addEventListener('input', function () {
                        updateLimits(variable);
                    });
                }

                if (maxInput) {
                    maxInput.addEventListener('input', function () {
                        updateLimits(variable);
                    });
                }

                populateUnitSelect(variable);
                setInputMode(variable, 'range');
            });

            document.getElementById('calculate').addEventListener('click', calculate);
            document.getElementById('randomize').addEventListener('click', randomize);
            updateValueLabels();
        });
    </script>
@endsection
