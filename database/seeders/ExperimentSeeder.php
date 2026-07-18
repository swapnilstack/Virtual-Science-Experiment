<?php

namespace Database\Seeders;

use App\Models\Experiment;
use Illuminate\Database\Seeder;

class ExperimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $experiments = [
            [
                'name' => 'pH of a Strong Acid',
                'slug' => 'ph-strong-acid',
                'category' => 'Chemistry',
                'summary' => 'Calculate the pH of a strong monoprotic acid solution.',
                'description' => 'Enter the acid concentration to compute pH assuming full dissociation for strong acids.',
                'instructions' => [
                    'Set the acid concentration in mol/L.',
                    'Calculate the pH using pH = -log10([H+]).',
                    'Observe how small changes in concentration affect pH.',
                ],
                'variables' => [
                    ['name' => 'concentration', 'label' => 'Concentration (mol/L)', 'type' => 'range', 'min' => 0.0001, 'max' => 1.0, 'step' => 0.0001, 'default' => 0.01, 'unit' => 'mol/L'],
                ],
            ],
            [
                'name' => 'Chemical Reaction Rate',
                'slug' => 'chemical-reaction-rate',
                'category' => 'Chemistry',
                'summary' => 'See how concentration and temperature affect reaction speed.',
                'description' => 'Experiment with reactant concentration and temperature to understand reaction rate changes. This virtual chemistry lab keeps students safe while teaching the impact of kinetic energy and collision frequency.',
                'instructions' => [
                    'Adjust the concentration and temperature controls.',
                    'Calculate the reaction rate and predicted completion time.',
                    'Watch how smaller changes in temperature influence rate more than concentration.',
                    'Discuss which variable has the greatest effect on rate.',
                ],
                'variables' => [
                    ['name' => 'concentration', 'label' => 'Concentration (mol/L)', 'type' => 'range', 'min' => 0.1, 'max' => 2.0, 'step' => 0.1, 'default' => 0.5, 'unit' => 'mol/L'],
                    ['name' => 'temperature', 'label' => 'Temperature (°C)', 'type' => 'range', 'min' => 0, 'max' => 100, 'step' => 1, 'default' => 25, 'unit' => '°C'],
                ],
            ],
            [
                'name' => 'Ohm’s Law Circuit',
                'slug' => 'ohms-law-circuit',
                'category' => 'Electricity',
                'summary' => 'Simulate simple circuits to calculate current and power.',
                'description' => 'Build and test a basic electrical circuit in a virtual lab. Adjust voltage and resistance to learn Ohm’s Law and the relationship between current, voltage, and power.',
                'instructions' => [
                    'Move the voltage and resistance controls to change the circuit conditions.',
                    'Calculate the current and power output.',
                    'Notice how current decreases when resistance increases for the same voltage.',
                    'Use the power calculation to compare energy delivered to the circuit.',
                ],
                'variables' => [
                    ['name' => 'voltage', 'label' => 'Voltage (V)', 'type' => 'range', 'min' => 1, 'max' => 24, 'step' => 1, 'default' => 12, 'unit' => 'V'],
                    ['name' => 'resistance', 'label' => 'Resistance (Ω)', 'type' => 'range', 'min' => 1, 'max' => 100, 'step' => 1, 'default' => 12, 'unit' => 'Ω'],
                ],
            ],
            [
                'name' => 'Projectile Motion',
                'slug' => 'projectile-motion',
                'category' => 'Physics',
                'summary' => 'Analyze launch angle and speed to predict range and height.',
                'description' => 'Simulate a projectile launch in a virtual physics lab. Adjust the launch speed and angle to calculate flight distance and maximum height.',
                'instructions' => [
                    'Set the launch speed and angle using the controls.',
                    'Calculate the projectile range and peak height.',
                    'Observe how the angle affects the distance traveled.',
                    'Compare the results to standard kinematics equations.',
                ],
                'variables' => [
                    ['name' => 'speed', 'label' => 'Speed (m/s)', 'type' => 'range', 'min' => 5, 'max' => 40, 'step' => 1, 'default' => 20, 'unit' => 'm/s'],
                    ['name' => 'angle', 'label' => 'Angle (°)', 'type' => 'range', 'min' => 10, 'max' => 80, 'step' => 1, 'default' => 45, 'unit' => '°'],
                ],
            ],
            [
                'name' => 'Thermal Expansion',
                'slug' => 'thermal-expansion',
                'category' => 'Physics',
                'summary' => 'See how temperature changes affect material length.',
                'description' => 'Study how materials expand in response to temperature change. This simulation calculates the new length of a rod based on its initial length and thermal coefficient.',
                'instructions' => [
                    'Adjust the initial length and temperature change.',
                    'Calculate the expanded length of the rod.',
                    'Observe how small temperature changes create measurable expansion.',
                    'Relate results to real-world engineering safety margins.',
                ],
                'variables' => [
                    ['name' => 'initial_length', 'label' => 'Length (m)', 'type' => 'range', 'min' => 0.5, 'max' => 5, 'step' => 0.1, 'default' => 1.0, 'unit' => 'm'],
                    ['name' => 'temperature_change', 'label' => 'Temperature Δ (°C)', 'type' => 'range', 'min' => 10, 'max' => 120, 'step' => 1, 'default' => 25, 'unit' => '°C'],
                ],
            ],
            [
                'name' => "Hooke's Law",
                'slug' => 'hookes-law',
                'category' => 'Physics',
                'summary' => 'Model spring extension under applied force.',
                'description' => 'Simulate the extension of a spring using Hooke\'s Law to relate force, spring constant, and displacement.',
                'instructions' => [
                    'Adjust spring constant and applied force.',
                    'Calculate displacement and potential energy stored.',
                    'Compare energy with the work done by the force.',
                ],
                'variables' => [
                    ['name' => 'force', 'label' => 'Force (N)', 'type' => 'range', 'min' => 0, 'max' => 100, 'step' => 1, 'default' => 10, 'unit' => 'N'],
                    ['name' => 'k', 'label' => 'Spring constant (N/m)', 'type' => 'range', 'min' => 10, 'max' => 1000, 'step' => 10, 'default' => 100, 'unit' => 'N/m'],
                ],
            ],
            [
                'name' => 'Lens Optics',
                'slug' => 'lens-optics',
                'category' => 'Physics',
                'summary' => 'Thin lens equation to locate images.',
                'description' => 'Use the thin lens equation 1/f = 1/do + 1/di to compute image distance and magnification.',
                'instructions' => [
                    'Set focal length and object distance.',
                    'Calculate image distance and magnification.',
                    'Discuss real vs virtual image formation.',
                ],
                'variables' => [
                    ['name' => 'focal_length', 'label' => 'Focal length (m)', 'type' => 'range', 'min' => 0.05, 'max' => 1.0, 'step' => 0.01, 'default' => 0.2, 'unit' => 'm'],
                    ['name' => 'object_distance', 'label' => 'Object distance (m)', 'type' => 'range', 'min' => 0.05, 'max' => 5.0, 'step' => 0.01, 'default' => 0.5, 'unit' => 'm'],
                ],
            ],
            [
                'name' => 'Conservation of Energy',
                'slug' => 'energy-conservation',
                'category' => 'Physics',
                'summary' => 'Exchange between potential and kinetic energy.',
                'description' => 'Simulate a block sliding from a height and convert potential energy to kinetic energy, neglecting friction.',
                'instructions' => [
                    'Set mass and drop height.',
                    'Calculate velocities and energies at bottom.',
                    'Verify total mechanical energy is conserved.',
                ],
                'variables' => [
                    ['name' => 'mass', 'label' => 'Mass (kg)', 'type' => 'range', 'min' => 0.1, 'max' => 10, 'step' => 0.1, 'default' => 1.0, 'unit' => 'kg'],
                    ['name' => 'height', 'label' => 'Height (m)', 'type' => 'range', 'min' => 0.1, 'max' => 50, 'step' => 0.1, 'default' => 5, 'unit' => 'm'],
                ],
            ],
            [
                'name' => 'Capacitor Discharge (RC Circuit)',
                'slug' => 'capacitor-discharge',
                'category' => 'Electricity',
                'summary' => 'Compute RC time constant and voltage decay of a discharging capacitor.',
                'description' => 'Explore how resistance and capacitance affect the time constant and voltage across a capacitor as it discharges.',
                'instructions' => [
                    'Set capacitance (µF), resistance (Ω), and initial voltage.',
                    'Calculate τ = R × C and estimate voltage after one time constant.',
                ],
                'variables' => [
                    ['name' => 'capacitance', 'label' => 'Capacitance (µF)', 'type' => 'range', 'min' => 0.1, 'max' => 1000, 'step' => 0.1, 'default' => 10, 'unit' => 'µF'],
                    ['name' => 'resistance', 'label' => 'Resistance (Ω)', 'type' => 'range', 'min' => 1, 'max' => 100000, 'step' => 1, 'default' => 1000, 'unit' => 'Ω'],
                    ['name' => 'initial_voltage', 'label' => 'Initial Voltage (V)', 'type' => 'range', 'min' => 0.1, 'max' => 100, 'step' => 0.1, 'default' => 5, 'unit' => 'V'],
                ],
            ],
            [
                'name' => 'Molarity Calculator',
                'slug' => 'molarity-calculator',
                'category' => 'Chemistry',
                'summary' => 'Compute solution molarity from mass, molar mass and volume.',
                'description' => 'Convert solute mass and molar mass into moles, then divide by solution volume to obtain molarity.',
                'instructions' => [
                    'Set mass of solute (g), molar mass (g/mol), and solution volume (L).',
                    'Calculate M = (mass / molar_mass) / volume.',
                ],
                'variables' => [
                    ['name' => 'mass', 'label' => 'Mass (g)', 'type' => 'range', 'min' => 0.1, 'max' => 500, 'step' => 0.1, 'default' => 1.0, 'unit' => 'g'],
                    ['name' => 'molar_mass', 'label' => 'Molar mass (g/mol)', 'type' => 'range', 'min' => 1, 'max' => 500, 'step' => 0.1, 'default' => 58.44, 'unit' => 'g/mol'],
                    ['name' => 'volume', 'label' => 'Volume (L)', 'type' => 'range', 'min' => 0.01, 'max' => 10, 'step' => 0.01, 'default' => 0.1, 'unit' => 'L'],
                ],
            ],
        ];

        foreach ($experiments as $experiment) {
            Experiment::updateOrCreate(['slug' => $experiment['slug']], $experiment);
        }
    }
}
