<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\Wali;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministrasiSekolahTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSeeText('Administrasi TK & SD');
        $response->assertSeeText('Masuk');
    }

    public function test_admin_can_login_with_seeded_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@sekolah.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_dashboard_can_be_rendered_for_authenticated_user(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Total Siswa Aktif');
        $response->assertSee('Siswa TK (Aktif)');
        $response->assertSee('Siswa SD (Aktif)');
        $response->assertSee('Jumlah Kelas');
        $response->assertSee('Siswa per Kelas');
        $response->assertSee('Pintasan');
        $response->assertSee('Ringkasan kas harian/bulanan: tahap 2, menunggu aturan keuangan dari sekolah');
    }

    public function test_data_siswa_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/siswa');

        $response->assertStatus(200);
        $response->assertSee('Daftar Siswa');
        $response->assertSee('Tambah Siswa');
        $response->assertSee('Semua Jenjang');
        $response->assertSee('Semua Rombel');
    }

    public function test_siswa_can_be_filtered_by_rombel(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelas1A = Kelas::where('nama', 'Kelas 1A')->first();
        $kelas1B = Kelas::where('nama', 'Kelas 1B')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'ROM-2026-001',
            'nama' => 'Anak Rombel Satu',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'L',
            'kelas_id' => $kelas1A->id,
        ]);
        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'ROM-2026-002',
            'nama' => 'Anak Rombel Dua',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'P',
            'kelas_id' => $kelas1B->id,
        ]);

        $response = $this->actingAs($admin)->get(route('siswa.index', [
            'kelas_id' => $kelas1A->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Anak Rombel Satu');
        $response->assertDontSee('Anak Rombel Dua');

        // The "Kelas" column prints the full rombel name, not just the number.
        $response->assertSee('<span class="font-medium">Kelas 1A (SD)</span>', false);
    }

    public function test_can_create_siswa_with_class_and_new_wali(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelasTkA = Kelas::where('nama', 'TK A1')->first();

        $response = $this->actingAs($admin)->post('/siswa', [
            'nis' => 'TK-2026-001',
            'nisn' => '1234567890',
            'nama' => 'Ahmad Fulan',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'tempat_lahir' => 'Jakarta',
            'tgl_lahir' => '2020-05-15',
            'alamat' => 'Jl. Mawar No. 10',
            'kelas_id' => $kelasTkA->id,
            'nama_wali' => 'Budi Santoso',
            'hubungan_wali' => 'Ayah',
            'no_hp_wali' => '08123456789',
        ]);

        $response->assertRedirect(route('siswa.index'));
        $response->assertSessionHas('success', 'Data siswa berhasil disimpan.');

        $this->assertDatabaseHas('siswa', [
            'nis' => 'TK-2026-001',
            'nisn' => '1234567890',
            'nama' => 'Ahmad Fulan',
            'jenjang' => 'TK',
        ]);

        $this->assertDatabaseHas('wali', [
            'nama' => 'Budi Santoso',
            'hubungan' => 'Ayah',
        ]);

        $this->assertDatabaseHas('siswa_kelas', [
            'kelas_id' => $kelasTkA->id,
            'status' => 'baru',
        ]);
    }

    public function test_data_wali_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/wali');

        $response->assertStatus(200);
        $response->assertSee('Daftar Wali Murid');
        $response->assertSee('Tambah Wali');
    }

    public function test_can_create_wali(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->post('/wali', [
            'nama' => 'Siti Aminah',
            'hubungan' => 'Ibu',
            'no_hp' => '081298765432',
            'email' => 'siti@contoh.com',
            'alamat' => 'Jl. Melati No. 5',
        ]);

        $response->assertRedirect(route('wali.index'));
        $response->assertSessionHas('success', 'Data wali berhasil disimpan.');

        $this->assertDatabaseHas('wali', [
            'nama' => 'Siti Aminah',
            'hubungan' => 'Ibu',
            'no_hp' => '081298765432',
        ]);
    }

    public function test_create_wali_requires_nama_and_hubungan(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->post('/wali', [
            'no_hp' => '081200000000',
        ]);

        $response->assertSessionHasErrors(['nama', 'hubungan']);
        $this->assertDatabaseCount('wali', 0);
    }

    public function test_data_kelas_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/kelas');

        $response->assertStatus(200);
        $response->assertSee('Daftar Kelas');
        $response->assertSee('Tambah Kelas');
        $response->assertSee('Tahun Ajaran Aktif');
    }

    public function test_can_create_kelas(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->post('/kelas', [
            'nama' => 'TK C',
            'jenjang' => 'TK',
        ]);

        $response->assertRedirect(route('kelas.index'));
        $response->assertSessionHas('success', 'Data kelas berhasil disimpan.');

        $this->assertDatabaseHas('kelas', [
            'nama' => 'TK C',
            'jenjang' => 'TK',
        ]);
    }

    public function test_create_kelas_rejects_duplicate_on_same_jenjang(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        // "TK A1" is seeded for jenjang TK.
        $response = $this->actingAs($admin)->post('/kelas', [
            'nama' => 'TK A1',
            'jenjang' => 'TK',
        ]);

        $response->assertSessionHasErrors('nama');
    }

    public function test_pendaftaran_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/pendaftaran?jenjang=TK');

        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Siswa Baru');
        $response->assertSee('Data Pribadi');
        $response->assertSee('Data Wali');
        $response->assertSee('Data Penempatan');
        $response->assertSee('Simpan Pendaftaran');
    }

    public function test_can_register_student_and_enroll_in_active_year(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelasTkA = Kelas::where('nama', 'TK A1')->first();
        $taAktif = TahunAjaran::aktif()->first();

        $response = $this->actingAs($admin)->post('/pendaftaran', [
            'nis' => 'PND-2026-001',
            'nisn' => '1234567890',
            'nama' => 'Nadia Putri',
            'jenis_kelamin' => 'P',
            'agama' => 'Islam',
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2021-03-10',
            'alamat' => 'Jl. Kenanga No. 3',
            'jenjang' => 'TK',
            'kelas_id' => $kelasTkA->id,
        ]);

        $response->assertRedirect(route('siswa.index'));
        $response->assertSessionHas('success', 'Pendaftaran siswa berhasil disimpan.');

        $this->assertDatabaseHas('siswa', [
            'nis' => 'PND-2026-001',
            'nama' => 'Nadia Putri',
            'jenjang' => 'TK',
            'status' => 'aktif',
        ]);

        $siswaId = Siswa::where('nis', 'PND-2026-001')->value('id');

        $this->assertDatabaseHas('siswa_kelas', [
            'siswa_id' => $siswaId,
            'kelas_id' => $kelasTkA->id,
            'tahun_ajaran_id' => $taAktif->id,
            'status' => 'baru',
        ]);
    }

    public function test_pendaftaran_requires_nis_nama_and_kelas(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->post('/pendaftaran', [
            'jenis_kelamin' => 'L',
            'jenjang' => 'TK',
        ]);

        $response->assertSessionHasErrors(['nis', 'nama', 'kelas_id']);
        $this->assertDatabaseCount('siswa', 0);
    }

    public function test_admin_can_delete_siswa_and_its_enrollment(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelasTkA = Kelas::where('nama', 'TK A1')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'DEL-2026-001',
            'nama' => 'Siswa Dihapus',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'kelas_id' => $kelasTkA->id,
        ]);

        $siswa = Siswa::where('nis', 'DEL-2026-001')->firstOrFail();

        $response = $this->actingAs($admin)->delete('/siswa/'.$siswa->id);

        $response->assertRedirect(route('siswa.index'));
        $response->assertSessionHas('success', 'Data siswa berhasil dihapus.');

        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
        $this->assertDatabaseMissing('siswa_kelas', ['siswa_id' => $siswa->id]);
    }

    public function test_admin_cannot_delete_wali_that_still_has_siswa(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'LINK-2026-001',
            'nama' => 'Anak Terikat',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'nama_wali' => 'Wali Terikat',
            'hubungan_wali' => 'Ayah',
            'no_hp_wali' => '081200000001',
        ]);

        $wali = Wali::where('nama', 'Wali Terikat')->firstOrFail();

        $response = $this->actingAs($admin)->delete('/wali/'.$wali->id);

        $response->assertRedirect(route('wali.index'));
        $response->assertSessionHas('error', 'Data wali tidak bisa dihapus karena masih terikat dengan data siswa');

        $this->assertDatabaseHas('wali', ['id' => $wali->id]);
    }

    public function test_admin_can_delete_wali_without_siswa(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Lepas',
            'hubungan' => 'Bibi',
            'no_hp' => '081200000002',
        ]);

        $wali = Wali::where('nama', 'Wali Lepas')->firstOrFail();

        $response = $this->actingAs($admin)->delete('/wali/'.$wali->id);

        $response->assertRedirect(route('wali.index'));
        $response->assertSessionHas('success', 'Data wali berhasil dihapus.');

        $this->assertDatabaseMissing('wali', ['id' => $wali->id]);
    }

    public function test_siswa_edit_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'EDT-2026-001',
            'nama' => 'Siswa Editable',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
        ]);

        $siswa = Siswa::where('nis', 'EDT-2026-001')->firstOrFail();

        $response = $this->actingAs($admin)->get('/siswa/'.$siswa->id.'/edit');

        $response->assertStatus(200);
        $response->assertSee('Edit Data Siswa');
        $response->assertSee('Siswa Editable');
        $response->assertSee('Simpan Perubahan');
    }

    public function test_admin_can_update_siswa_without_touching_enrollment(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelasTkA = Kelas::where('nama', 'TK A1')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'UPD-2026-001',
            'nama' => 'Nama Awal',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'kelas_id' => $kelasTkA->id,
        ]);

        $siswa = Siswa::where('nis', 'UPD-2026-001')->firstOrFail();

        $response = $this->actingAs($admin)->patch('/siswa/'.$siswa->id, [
            'nis' => 'UPD-2026-001',
            'nisn' => '1234567890',
            'nama' => 'Nama Diperbarui',
            'jenis_kelamin' => 'L',
            'jenjang' => 'TK',
            'agama' => 'Islam',
            'tempat_lahir' => 'Bogor',
            'tgl_lahir' => '2020-01-02',
            'alamat' => 'Jl. Baru No. 1',
        ]);

        $response->assertRedirect(route('siswa.index'));
        $response->assertSessionHas('success', 'Data siswa berhasil diperbarui.');

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'nama' => 'Nama Diperbarui',
            'nisn' => '1234567890',
            'alamat' => 'Jl. Baru No. 1',
        ]);

        $this->assertDatabaseHas('siswa_kelas', [
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelasTkA->id,
        ]);
    }

    public function test_update_siswa_keeps_its_own_nis_and_nisn(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'OWN-2026-001',
            'nisn' => '1111111111',
            'nama' => 'Siswa Sendiri',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'P',
        ]);

        $siswa = Siswa::where('nis', 'OWN-2026-001')->firstOrFail();

        $response = $this->actingAs($admin)->patch('/siswa/'.$siswa->id, [
            'nis' => 'OWN-2026-001',
            'nisn' => '1111111111',
            'nama' => 'Siswa Sendiri',
            'jenis_kelamin' => 'P',
            'jenjang' => 'SD',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('siswa.index'));
    }

    public function test_update_siswa_rejects_nis_of_another_student(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'AAA-2026-001',
            'nama' => 'Siswa Satu',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'L',
        ]);
        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'BBB-2026-002',
            'nama' => 'Siswa Dua',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'L',
        ]);

        $siswaDua = Siswa::where('nis', 'BBB-2026-002')->firstOrFail();

        $response = $this->actingAs($admin)->patch('/siswa/'.$siswaDua->id, [
            'nis' => 'AAA-2026-001',
            'nama' => 'Siswa Dua',
            'jenis_kelamin' => 'L',
            'jenjang' => 'SD',
        ]);

        $response->assertSessionHasErrors('nis');
        $this->assertDatabaseHas('siswa', ['id' => $siswaDua->id, 'nis' => 'BBB-2026-002']);
    }

    public function test_wali_edit_screen_can_be_rendered(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Diedit',
            'hubungan' => 'Ayah',
            'no_hp' => '081200000003',
            'email' => 'walidiedit@contoh.com',
            'alamat' => 'Jl. Melati No. 4',
        ]);

        $wali = Wali::where('nama', 'Wali Diedit')->firstOrFail();

        $response = $this->actingAs($admin)->get('/wali/'.$wali->id.'/edit');

        $response->assertStatus(200);
        $response->assertSee('Edit Wali Murid');
        $response->assertSee('Simpan Perubahan');
        $response->assertSee(route('wali.update', $wali), false);

        // The form is a page of its own, not the index with an open modal.
        $response->assertDontSee('Daftar Wali Murid');

        // Every field is filled from the stored record.
        $response->assertSee('value="Wali Diedit"', false);
        $response->assertSee('value="081200000003"', false);
        $response->assertSee('value="walidiedit@contoh.com"', false);
        $response->assertSee('Jl. Melati No. 4');
    }

    public function test_wali_edit_page_shows_validation_errors_from_update(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Gagal',
            'hubungan' => 'Ibu',
            'no_hp' => '081200000009',
        ]);

        $wali = Wali::where('nama', 'Wali Gagal')->firstOrFail();

        // Submitting from the edit page sends the staff back to that page,
        // where the message belongs, instead of reopening a modal elsewhere.
        // followingRedirects() keeps the POST and the page it lands on in one
        // session cycle, so the flashed error bag is visible there.
        $response = $this->actingAs($admin)
            ->from('/wali/'.$wali->id.'/edit')
            ->followingRedirects()
            ->patch('/wali/'.$wali->id, ['hubungan' => 'Ibu']);

        $response->assertStatus(200);
        $response->assertSee('Edit Wali Murid');
        $response->assertSee('Nama lengkap wajib diisi.');

        $this->assertDatabaseHas('wali', [
            'id' => $wali->id,
            'nama' => 'Wali Gagal',
            'hubungan' => 'Ibu',
        ]);
    }

    public function test_wali_index_links_edit_to_its_own_page(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Tautan',
            'hubungan' => 'Ibu',
            'no_hp' => '081200000007',
        ]);

        $wali = Wali::where('nama', 'Wali Tautan')->firstOrFail();

        $response = $this->actingAs($admin)->get('/wali');

        $response->assertStatus(200);
        $response->assertSee(route('wali.edit', $wali), false);
        $response->assertDontSee('Edit Wali Murid');
        // Tambah and Hapus keep their dialogs on the list page.
        $response->assertSee('Tambah Wali Murid');
        $response->assertSee('Hapus Data Wali');
    }

    public function test_table_action_buttons_meet_minimum_tap_target(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Ukuran',
            'hubungan' => 'Ayah',
            'no_hp' => '081200000008',
        ]);
        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'TAP-2026-001',
            'nama' => 'Siswa Ukuran',
            'jenjang' => 'SD',
            'jenis_kelamin' => 'P',
        ]);

        foreach (['/siswa', '/wali'] as $path) {
            $response = $this->actingAs($admin)->get($path);

            $response->assertStatus(200);
            $response->assertSee('min-h-[44px]', false);
            $response->assertDontSee('min-h-[36px]', false);
        }
    }

    public function test_admin_can_update_wali(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Lama',
            'hubungan' => 'Ibu',
            'no_hp' => '081200000004',
        ]);

        $wali = Wali::where('nama', 'Wali Lama')->firstOrFail();

        $response = $this->actingAs($admin)->patch('/wali/'.$wali->id, [
            'nama' => 'Wali Baru',
            'hubungan' => 'Ayah',
            'no_hp' => '081200000005',
            'email' => 'walibaru@contoh.com',
            'alamat' => 'Jl. Anyar No. 7',
        ]);

        $response->assertRedirect(route('wali.index'));
        $response->assertSessionHas('success', 'Data wali berhasil diperbarui.');

        $this->assertDatabaseHas('wali', [
            'id' => $wali->id,
            'nama' => 'Wali Baru',
            'hubungan' => 'Ayah',
            'no_hp' => '081200000005',
            'email' => 'walibaru@contoh.com',
        ]);
    }

    public function test_update_wali_requires_nama_and_hubungan(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $this->actingAs($admin)->post('/wali', [
            'nama' => 'Wali Valid',
            'hubungan' => 'Kakek',
            'no_hp' => '081200000006',
        ]);

        $wali = Wali::where('nama', 'Wali Valid')->firstOrFail();

        $response = $this->actingAs($admin)->patch('/wali/'.$wali->id, [
            'no_hp' => '081200000006',
        ]);

        $response->assertSessionHasErrors(['nama', 'hubungan']);
        $this->assertDatabaseHas('wali', [
            'id' => $wali->id,
            'nama' => 'Wali Valid',
            'hubungan' => 'Kakek',
        ]);
    }

    public function test_naik_kelas_screen_can_be_rendered_for_jenjang(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/naik-kelas?jenjang=TK');

        $response->assertStatus(200);
        $response->assertSee('Proses Naik Kelas');
        $response->assertSee('Tahun ajaran aktif');
        $response->assertSee('2026/2027');
        $response->assertSee('Kelas Asal');
        $response->assertSee('Kelas Tujuan');
        $response->assertSee('TK A1');
        $response->assertDontSee('Kelas 2A');
        $response->assertSee(route('naik-kelas.store'), false);
    }

    public function test_naik_kelas_screen_lists_students_of_selected_origin_class(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();
        $taLalu = TahunAjaran::create(['tahun' => '2025/2026', 'aktif' => false]);

        $ani = Siswa::create([
            'nis' => 'NK-101',
            'nama' => 'Ani Satu',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);
        SiswaKelas::create([
            'siswa_id' => $ani->id,
            'kelas_id' => $tkA->id,
            'tahun_ajaran_id' => $taLalu->id,
            'status' => 'aktif',
        ]);

        $budi = Siswa::create([
            'nis' => 'NK-102',
            'nama' => 'Budi Dua',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);
        SiswaKelas::create([
            'siswa_id' => $budi->id,
            'kelas_id' => $tkB->id,
            'tahun_ajaran_id' => $taLalu->id,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkA->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Ani Satu');
        $response->assertSee('Perempuan');
        $response->assertDontSee('Budi Dua');
        $response->assertSee('data-siswa-checkbox', false);
        $response->assertSee('Pilih semua siswa');
        $response->assertSee('x-model="terpilih"', false);
    }

    public function test_admin_can_promote_students_and_keep_previous_history(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();
        $taAktif = TahunAjaran::aktif()->firstOrFail();
        $taLalu = TahunAjaran::create(['tahun' => '2025/2026', 'aktif' => false]);

        $siswaIds = [];
        foreach ([['NK-201', 'Citra Naik', 'P'], ['NK-202', 'Dedi Naik', 'L']] as [$nis, $nama, $jenisKelamin]) {
            $siswa = Siswa::create([
                'nis' => $nis,
                'nama' => $nama,
                'jenjang' => 'TK',
                'jenis_kelamin' => $jenisKelamin,
                'status' => 'aktif',
            ]);
            SiswaKelas::create([
                'siswa_id' => $siswa->id,
                'kelas_id' => $tkA->id,
                'tahun_ajaran_id' => $taLalu->id,
                'status' => 'aktif',
            ]);
            $siswaIds[] = $siswa->id;
        }

        $response = $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => $siswaIds,
            'kelas_tujuan_id' => $tkB->id,
        ]);

        $response->assertRedirect(route('naik-kelas.index'));
        $response->assertSessionHas('success', 'Siswa berhasil dinaikkan / dipindah ke kelas baru!');

        foreach ($siswaIds as $siswaId) {
            // The placement for the active year.
            $this->assertDatabaseHas('siswa_kelas', [
                'siswa_id' => $siswaId,
                'kelas_id' => $tkB->id,
                'tahun_ajaran_id' => $taAktif->id,
                'status' => 'aktif',
            ]);

            // The enrollment of the previous year is kept as history.
            $this->assertDatabaseHas('siswa_kelas', [
                'siswa_id' => $siswaId,
                'kelas_id' => $tkA->id,
                'tahun_ajaran_id' => $taLalu->id,
                'status' => 'aktif',
            ]);
        }

        $this->assertDatabaseCount('siswa_kelas', 4);
    }

    public function test_naik_kelas_does_not_duplicate_enrollment_in_the_same_year(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();
        $taAktif = TahunAjaran::aktif()->firstOrFail();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'NK-601',
            'nama' => 'Hana Ganda',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'P',
            'kelas_id' => $tkA->id,
        ]);

        $hana = Siswa::where('nis', 'NK-601')->firstOrFail();

        // Processing the same student twice in the active year must update the
        // single enrollment row instead of stacking another active class.
        $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$hana->id],
            'kelas_tujuan_id' => $tkB->id,
        ]);
        $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$hana->id],
            'kelas_tujuan_id' => $tkB->id,
        ]);

        $this->assertDatabaseCount('siswa_kelas', 1);
        $this->assertDatabaseHas('siswa_kelas', [
            'siswa_id' => $hana->id,
            'kelas_id' => $tkB->id,
            'tahun_ajaran_id' => $taAktif->id,
            'status' => 'aktif',
        ]);
    }

    public function test_students_leave_origin_list_after_being_promoted(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();
        $taLalu = TahunAjaran::create(['tahun' => '2025/2026', 'aktif' => false]);

        $indra = Siswa::create([
            'nis' => 'NK-701',
            'nama' => 'Indra Plot',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'status' => 'aktif',
        ]);
        SiswaKelas::create([
            'siswa_id' => $indra->id,
            'kelas_id' => $tkA->id,
            'tahun_ajaran_id' => $taLalu->id,
            'status' => 'aktif',
        ]);

        // Before promotion the previous-year placement keeps the student visible.
        $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkA->id,
        ]))->assertSee('Indra Plot');

        $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$indra->id],
            'kelas_tujuan_id' => $tkB->id,
        ]);

        // After promotion the active-year placement removes the student.
        $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkA->id,
        ]))->assertDontSee('Indra Plot');
    }

    public function test_sd_target_classes_allow_repeating_the_origin_class(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelas4 = Kelas::where('nama', 'Kelas 4A')->first();

        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'SD',
            'kelas_asal_id' => $kelas4->id,
        ]));

        $response->assertStatus(200);

        // Tingkat 4 (tinggal kelas) or tingkat 5 (naik satu tingkat) only, never
        // tingkat 6. Lower tingkat are excluded as well. Every rombel of the
        // allowed tingkat is offered.
        $this->assertEqualsCanonicalizing(
            ['Kelas 4A', 'Kelas 4B', 'Kelas 4C', 'Kelas 5A', 'Kelas 5B', 'Kelas 5C'],
            $this->kelasTujuanNames($response->getContent())
        );
    }

    public function test_sd_top_class_target_classes_only_allow_repeating(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $kelas6 = Kelas::where('nama', 'Kelas 6A')->first();

        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'SD',
            'kelas_asal_id' => $kelas6->id,
        ]));

        $response->assertStatus(200);

        // Tingkat 6 is the last level here, so only its own rombel are offered.
        $this->assertEqualsCanonicalizing(
            ['Kelas 6A', 'Kelas 6B', 'Kelas 6C'],
            $this->kelasTujuanNames($response->getContent())
        );
    }

    public function test_tk_a_target_classes_allow_repeating_a_and_moving_to_b(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();

        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkA->id,
        ]));

        $response->assertStatus(200);

        $this->assertEqualsCanonicalizing(
            ['TK A1', 'TK A2', 'TK A3', 'TK B1', 'TK B2', 'TK B3'],
            $this->kelasTujuanNames($response->getContent())
        );
    }

    public function test_tk_b_target_classes_only_allow_repeating_b(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();

        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkB->id,
        ]));

        $response->assertStatus(200);

        $this->assertEqualsCanonicalizing(
            ['TK B1', 'TK B2', 'TK B3'],
            $this->kelasTujuanNames($response->getContent())
        );
    }

    public function test_naik_kelas_requires_students_and_target_class(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->post('/naik-kelas', []);

        $response->assertSessionHasErrors(['siswa_id', 'kelas_tujuan_id']);
        $this->assertDatabaseCount('siswa_kelas', 0);
    }

    public function test_naik_kelas_rejects_unknown_target_class(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'NK-301',
            'nama' => 'Eka Tujuan',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'P',
            'kelas_id' => $tkA->id,
        ]);

        $eka = Siswa::where('nis', 'NK-301')->firstOrFail();

        $response = $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$eka->id],
            'kelas_tujuan_id' => 999999,
        ]);

        $response->assertSessionHasErrors('kelas_tujuan_id');
        $this->assertDatabaseCount('siswa_kelas', 1);
    }

    public function test_naik_kelas_needs_an_active_academic_year(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $tkB = Kelas::where('nama', 'TK B1')->first();

        $this->actingAs($admin)->post('/siswa', [
            'nis' => 'NK-401',
            'nama' => 'Fajar Tahun',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'L',
            'kelas_id' => $tkA->id,
        ]);

        $fajar = Siswa::where('nis', 'NK-401')->firstOrFail();
        TahunAjaran::query()->update(['aktif' => false]);

        $response = $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$fajar->id],
            'kelas_tujuan_id' => $tkB->id,
        ]);

        $response->assertRedirect(route('naik-kelas.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('siswa_kelas', 1);
    }

    public function test_naik_kelas_restores_selected_students_after_validation_error(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();
        $tkA = Kelas::where('nama', 'TK A1')->first();
        $taLalu = TahunAjaran::create(['tahun' => '2025/2026', 'aktif' => false]);

        $gita = Siswa::create([
            'nis' => 'NK-501',
            'nama' => 'Gita Ulang',
            'jenjang' => 'TK',
            'jenis_kelamin' => 'P',
            'status' => 'aktif',
        ]);
        SiswaKelas::create([
            'siswa_id' => $gita->id,
            'kelas_id' => $tkA->id,
            'tahun_ajaran_id' => $taLalu->id,
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)->post('/naik-kelas', [
            'siswa_id' => [$gita->id],
            'kelas_tujuan_id' => '',
        ])->assertSessionHasErrors('kelas_tujuan_id');

        // The class of origin comes back from the previous url, the checked
        // students are re-marked from the flashed input.
        $response = $this->actingAs($admin)->get(route('naik-kelas.index', [
            'jenjang' => 'TK',
            'kelas_asal_id' => $tkA->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Gita Ulang');
        $response->assertSee('data-terpilih="'.$gita->id.'"', false);
        $response->assertSee('value="'.$gita->id.'"', false);
    }

    public function test_sidebar_links_naik_kelas_per_jenjang(): void
    {
        $admin = User::where('email', 'admin@sekolah.test')->first();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertSee(route('naik-kelas.index', ['jenjang' => 'TK']), false);
        $response->assertSee(route('naik-kelas.index', ['jenjang' => 'SD']), false);
    }

    public function test_naik_kelas_requires_authentication(): void
    {
        $this->get('/naik-kelas')->assertRedirect('/login');
    }

    /**
     * Names of the classes offered inside the "Kelas Tujuan" select only, so
     * the "Kelas Asal" options do not leak into the assertion.
     *
     * @return array<int, string>
     */
    private function kelasTujuanNames(string $html): array
    {
        $start = strpos($html, 'name="kelas_tujuan_id"');
        $end = strpos($html, '</select>', $start);
        $select = substr($html, $start, $end - $start);

        preg_match_all('/<option value="(\d+)"[^>]*>\s*([^<(]+)/', $select, $matches);

        return array_map('trim', $matches[2]);
    }
}
