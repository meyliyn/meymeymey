<?php

namespace App\Http\Controllers;

use App\Models\Materi;

class SimulasiController extends Controller
{
    /**
     * Daftar semua simulasi yang tersedia.
     */
    public function index()
    {
        return view('simulasi.index');
    }

    /**
     * Halaman simulasi spesifik berdasarkan simulasi_key.
     * Contoh: /simulasi/ph-simulator
     */
    public function show(string $key)
    {
        // Cari materi yang memakai simulasi_key ini (untuk menampilkan konteks)
        $materi = Materi::where('simulasi_key', $key)->first();

        // Daftar semua simulasi yang valid beserta metadata-nya
        $simulations = self::simulationRegistry();

        if (!isset($simulations[$key])) {
            abort(404, 'Simulasi tidak ditemukan.');
        }

        $simulation = $simulations[$key];

        return view('simulasi.show', compact('key', 'materi', 'simulation', 'simulations'));
    }

    /**
     * Registry semua simulasi: key => metadata (nama, deskripsi, ikon, link PhET/eksternal)
     */
    public static function simulationRegistry(): array
    {
        return [
            'atom-visualizer' => [
                'nama'        => 'Visualizer Struktur Atom',
                'icon'        => '⚛️',
                'deskripsi'   => 'Eksplorasi struktur atom, proton, neutron, dan elektron secara 3D interaktif. Ubah nomor atom dan lihat konfigurasi elektron berubah secara real-time.',
                'color'       => 'from-blue-600 to-indigo-700',
                'materi_slug' => 'teori-atom',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Atom Interaktif',
                        'url'         => 'https://phet.colorado.edu/sims/html/build-an-atom/latest/build-an-atom_all.html',
                        'desc'        => 'Bangun atom sendiri dengan proton, neutron, dan elektron (PhET Colorado)',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '🌐 Model Atom Bohr (Visual)',
                        'url'         => 'https://phet.colorado.edu/sims/html/models-of-the-hydrogen-atom/latest/models-of-the-hydrogen-atom_all.html',
                        'desc'        => 'Perkembangan model atom hidrogen (Rutherford, Bohr, Kuantum)',
                        'embed'       => false,
                    ],
                ],
            ],
            'periodic-table' => [
                'nama'        => 'Tabel Periodik 118 Unsur',
                'icon'        => '📊',
                'deskripsi'   => 'Jelajahi tabel periodik lengkap 118 unsur dengan sifat kimia, konfigurasi elektron, dan tren periodik secara interaktif.',
                'color'       => 'from-cyan-600 to-blue-700',
                'materi_slug' => 'sistem-periodik',
                'links'       => [
                    [
                        'label'       => '🌐 Ptable – Tabel Periodik Interaktif',
                        'url'         => 'https://www.ptable.com/',
                        'desc'        => 'Tabel periodik paling lengkap dan interaktif: klik unsur untuk melihat semua propertinya',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '🔬 PhET: Periodik',
                        'url'         => 'https://phet.colorado.edu/sims/html/build-an-atom/latest/build-an-atom_all.html',
                        'desc'        => 'Bangun atom untuk memahami posisi unsur di tabel periodik',
                        'embed'       => false,
                    ],
                ],
            ],
            'bonding-builder' => [
                'nama'        => 'Simulasi Ikatan Kimia',
                'icon'        => '🔗',
                'deskripsi'   => 'Visualisasikan pembentukan ikatan ionik, kovalen, dan koordinasi. Lihat bagaimana elektron berpindah dan membentuk molekul.',
                'color'       => 'from-violet-600 to-purple-700',
                'materi_slug' => 'ikatan-kimia',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Bentuk Molekul',
                        'url'         => 'https://phet.colorado.edu/sims/html/molecule-shapes/latest/molecule-shapes_all.html',
                        'desc'        => 'Simulasi geometri dan bentuk molekul 3D berdasarkan teori VSEPR (PhET Colorado)',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '⚡ PhET: Polaritas Ikatan',
                        'url'         => 'https://phet.colorado.edu/sims/html/molecule-polarity/latest/molecule-polarity_all.html',
                        'desc'        => 'Visualisasi polaritas ikatan kovalen dan momen dipol molekul',
                        'embed'       => false,
                    ],
                ],
            ],
            'stoichiometry-calc' => [
                'nama'        => 'Kalkulator Stoikiometri & Mol',
                'icon'        => '🧮',
                'deskripsi'   => 'Hitung mol, massa, volume gas, dan jumlah partikel. Eksplorasi pereaksi pembatas dan persentase hasil reaksi.',
                'color'       => 'from-emerald-600 to-teal-700',
                'materi_slug' => 'stoikiometri',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Reaktan, Produk & Sisa',
                        'url'         => 'https://phet.colorado.edu/sims/html/reactants-products-and-leftovers/latest/reactants-products-and-leftovers_all.html',
                        'desc'        => 'Eksplorasi stoikiometri reaksi kimia, pereaksi pembatas, dan produk yang terbentuk',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '⚖️ PhET: Balancing Chemical Equations',
                        'url'         => 'https://phet.colorado.edu/sims/html/balancing-chemical-equations/latest/balancing-chemical-equations_all.html',
                        'desc'        => 'Latihan menyetarakan persamaan reaksi kimia secara interaktif',
                        'embed'       => false,
                    ],
                ],
            ],
            'electrolyte-sim' => [
                'nama'        => 'Simulasi Larutan Elektrolit & Redoks',
                'icon'        => '💧',
                'deskripsi'   => 'Uji daya hantar listrik larutan elektrolit kuat, lemah, dan non-elektrolit. Visualisasi ion dalam larutan.',
                'color'       => 'from-blue-600 to-cyan-600',
                'materi_slug' => 'larutan-elektrolit',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Konsentrasi & Daya Hantar',
                        'url'         => 'https://phet.colorado.edu/sims/html/concentration/latest/concentration_all.html',
                        'desc'        => 'Simulasi konsentrasi larutan, pengenceran, dan visualisasi partikel ion',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '⚡ PhET: Sel Elektrolisis',
                        'url'         => 'https://phet.colorado.edu/sims/html/electrolysis/latest/electrolysis_all.html',
                        'desc'        => 'Simulasi elektrolisis air dan proses redoks pada sel elektrolitik',
                        'embed'       => false,
                    ],
                ],
            ],
            'thermo-sim' => [
                'nama'        => 'Simulasi Termokimia',
                'icon'        => '🌡️',
                'deskripsi'   => 'Eksplorasi reaksi eksoterm dan endoterm, energi ikatan, dan perhitungan perubahan entalpi (ΔH) dengan simulasi kalorimeter.',
                'color'       => 'from-orange-600 to-red-600',
                'materi_slug' => 'termokimia',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Energi & Perubahan Bentuk Benda',
                        'url'         => 'https://phet.colorado.edu/sims/html/energy-forms-and-changes/latest/energy-forms-and-changes_all.html',
                        'desc'        => 'Visualisasi transfer energi panas pada berbagai sistem',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '🌡️ PhET: States of Matter',
                        'url'         => 'https://phet.colorado.edu/sims/html/states-of-matter/latest/states-of-matter_all.html',
                        'desc'        => 'Eksplorasi perubahan wujud zat dan energi kinetik molekul',
                        'embed'       => false,
                    ],
                ],
            ],
            'kinetics-sim' => [
                'nama'        => 'Simulasi Laju Reaksi',
                'icon'        => '⚡',
                'deskripsi'   => 'Visualisasi teori tumbukan dan faktor-faktor yang mempengaruhi laju reaksi: suhu, konsentrasi, luas permukaan, dan katalis.',
                'color'       => 'from-yellow-500 to-orange-600',
                'materi_slug' => 'laju-reaksi',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Reactions & Rates',
                        'url'         => 'https://phet.colorado.edu/sims/html/reactions-and-rates/latest/reactions-and-rates_all.html',
                        'desc'        => 'Simulasi tumbukan antar molekul dan pengaruh suhu terhadap laju reaksi',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '🌡️ PhET: Gas Ideal & Tumbukan',
                        'url'         => 'https://phet.colorado.edu/sims/html/gas-properties/latest/gas-properties_all.html',
                        'desc'        => 'Eksplorasi gerak dan tumbukan molekul gas pada berbagai kondisi suhu',
                        'embed'       => false,
                    ],
                ],
            ],
            'equilibrium-sim' => [
                'nama'        => 'Simulasi Kesetimbangan Kimia',
                'icon'        => '⚖️',
                'deskripsi'   => 'Eksplorasi kesetimbangan dinamis, asas Le Chatelier, dan pengaruh perubahan konsentrasi, suhu, dan tekanan terhadap kesetimbangan.',
                'color'       => 'from-teal-600 to-emerald-600',
                'materi_slug' => 'kesetimbangan-kimia',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Kesetimbangan Reaksi',
                        'url'         => 'https://phet.colorado.edu/sims/html/reaction-and-rates/latest/reaction-and-rates_all.html',
                        'desc'        => 'Simulasi kesetimbangan dinamis antara reaktan dan produk',
                        'embed'       => false,
                    ],
                    [
                        'label'       => '⚖️ PhET: Acid-Base Solutions',
                        'url'         => 'https://phet.colorado.edu/sims/html/acid-base-solutions/latest/acid-base-solutions_all.html',
                        'desc'        => 'Kesetimbangan asam-basa dan konstanta kesetimbangan (Ka/Kb)',
                        'embed'       => true,
                    ],
                ],
            ],
            'ph-simulator' => [
                'nama'        => 'Simulator pH Asam-Basa',
                'icon'        => '🧪',
                'deskripsi'   => 'Hitung dan visualisasi pH larutan asam dan basa kuat/lemah. Lihat perubahan warna indikator secara real-time.',
                'color'       => 'from-rose-600 to-pink-600',
                'materi_slug' => 'larutan-asam-basa',
                'links'       => [
                    [
                        'label'       => '🔬 PhET: Acid-Base Solutions',
                        'url'         => 'https://phet.colorado.edu/sims/html/acid-base-solutions/latest/acid-base-solutions_all.html',
                        'desc'        => 'Simulasi interaktif asam-basa kuat dan lemah, ion H⁺/OH⁻, dan indikator pH',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '🌡️ PhET: pH Scale',
                        'url'         => 'https://phet.colorado.edu/sims/html/ph-scale/latest/ph-scale_all.html',
                        'desc'        => 'Visualisasi skala pH dan konsentrasi H₃O⁺/OH⁻ dalam berbagai larutan',
                        'embed'       => false,
                    ],
                ],
            ],
            'equation-balancer' => [
                'nama'        => 'Penyetara Persamaan Reaksi Kimia',
                'icon'        => '🔥',
                'deskripsi'   => 'Latihan menyetarakan persamaan reaksi kimia secara interaktif menggunakan hukum kekekalan massa.',
                'color'       => 'from-red-600 to-orange-600',
                'materi_slug' => null,
                'links'       => [
                    [
                        'label'       => '⚖️ PhET: Balancing Chemical Equations',
                        'url'         => 'https://phet.colorado.edu/sims/html/balancing-chemical-equations/latest/balancing-chemical-equations_all.html',
                        'desc'        => 'Game interaktif menyetarakan persamaan reaksi dengan visualisasi atom',
                        'embed'       => true,
                    ],
                ],
            ],
            'galvanic-cell' => [
                'nama'        => 'Sel Volta & Elektrokimia',
                'icon'        => '🔋',
                'deskripsi'   => 'Eksplorasi sel galvani (Volta), potensial elektrode, dan reaksi redoks pada sel elektrokimia.',
                'color'       => 'from-slate-600 to-zinc-700',
                'materi_slug' => null,
                'links'       => [
                    [
                        'label'       => '🔋 PhET: Circuit Construction Kit',
                        'url'         => 'https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html',
                        'desc'        => 'Simulasi rangkaian listrik DC untuk memahami prinsip sel Volta',
                        'embed'       => true,
                    ],
                    [
                        'label'       => '⚡ PhET: Elektrolisis',
                        'url'         => 'https://phet.colorado.edu/sims/html/electrolysis/latest/electrolysis_all.html',
                        'desc'        => 'Simulasi proses elektrolisis dan reaksi redoks',
                        'embed'       => false,
                    ],
                ],
            ],
        ];
    }
}
