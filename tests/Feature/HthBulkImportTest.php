<?php

namespace Tests\Feature;

use App\Models\HthObservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HthBulkImportTest extends TestCase
{
    use RefreshDatabase;

    private function sampleTsv32Rows(): string
    {
        return implode("\n", [
            "NO\tPROPINSI\tKABUPATEN\tKECAMATAN\tSTASIUN\tBUJUR\tLINTANG\tHTH\tKRITERIA\tKETERANGAN",
            "1\tPAPUA\tMERAUKE\tMALIND\tSUKAMAJU\t140.1943889\t-8.244166667\t6\t2\t(6-10 hari) Pendek",
            "2\tPAPUA\tMERAUKE\tMERAUKE\tAMUN KAY\t140.4689722\t-8.409972222\t5\t1\t(1-5 hari) Sangat Pendek",
            "3\tPAPUA\tMERAUKE\tMALIND\tKUMBE\t140.2565833\t-8.3485\t5\t1\t(1-5 hari) Sangat Pendek",
            "4\tPAPUA\tMERAUKE\tOKABA\tOKABA\t139.7158333\t-8.088527778\t4\t1\t(1-5 hari) Sangat Pendek",
            "5\tPAPUA\tMERAUKE\tKURIK\tWONOREJO\t140.2678611\t-8.243\t4\t1\t(1-5 hari) Sangat Pendek",
            "6\tPAPUA\tMERAUKE\tTUBANG\tTUBANG\t139.1090556\t-8.125388889\t3\t1\t(1-5 hari) Sangat Pendek",
            "7\tPAPUA\tMERAUKE\tSOTA\tSOTA\t140.9980278\t-8.428666667\t3\t1\t(1-5 hari) Sangat Pendek",
            "8\tPAPUA\tMERAUKE\tKIMAAM\tKIMAAM\t138.8645556\t-7.986305556\t3\t1\t(1-5 hari) Sangat Pendek",
            "9\tPAPUA\tMERAUKE\tKURIK\tSALOR INDAH\t140.3601944\t-8.2455\t3\t1\t(1-5 hari) Sangat Pendek",
            "10\tPAPUA\tBOVEN DIGOEL\tJAIR\tASIKIE\t140.4231944\t-6.642\t2\t1\t(1-5 hari) Sangat Pendek",
            "11\tPAPUA\tMAPPI\tOBAA\tOBAA_MAPPI\t139.31\t-6.528\t2\t1\t(1-5 hari) Sangat Pendek",
            "12\tPAPUA\tMERAUKE\tJAGEBOB\tMIMIBARU\t140.8014722\t-8.187194444\t2\t1\t(1-5 hari) Sangat Pendek",
            "13\tPAPUA\tTIMIKA\tMIMIKA BARU\tMETEOROLOGI TIMIKA\t136.55\t-4.75\t2\t1\t(1-5 hari) Sangat Pendek",
            "14\tPAPUA\tTIMIKA\tIWAKA_2\tIWAKA_2\t136.6891111\t-4.362888889\t2\t1\t(1-5 hari) Sangat Pendek",
            "15\tPAPUA\tBOVEN DIGOEL\tMANDOBO\tMETEOROLOGI TANAH MERAH\t140.3\t-6.099972222\t1\t1\t(1-5 hari) Sangat Pendek",
            "16\tPAPUA\tMAPPI\tASSUE\tASSUE_MAPPI\t139.14\t-6.125\t1\t1\t(1-5 hari) Sangat Pendek",
            "17\tPAPUA\tMERAUKE\tJAGEBOB\tJAGEBOB 11\t140.74\t-7.828\t1\t1\t(1-5 hari) Sangat Pendek",
            "18\tPAPUA\tMERAUKE\tJAGEBOB\tJAGEBOB\t140.7586667\t-8.055083333\t1\t1\t(1-5 hari) Sangat Pendek",
            "19\tPAPUA\tMERAUKE\tULILIN\tULILIN\t140.6626667\t-7.325277778\t1\t1\t(1-5 hari) Sangat Pendek",
            "20\tPAPUA\tMERAUKE\tMERAUKE\tMETEOROLOGI MERAUKE\t140.3699722\t-8.47\t1\t1\t(1-5 hari) Sangat Pendek",
            "21\tPAPUA\tMERAUKE\tANIMHA\tWAYAUW\t140.4541389\t-7.974111111\t1\t1\t(1-5 hari) Sangat Pendek",
            "22\tPAPUA\tMERAUKE\tNAUKENJERAI\tONGGAYA\t140.5627778\t-8.698722222\t1\t1\t(1-5 hari) Sangat Pendek",
            "23\tPAPUA\tMERAUKE\tMUTING\tALFASERA 2\t140.5920556\t-7.405944444\t1\t1\t(1-5 hari) Sangat Pendek",
            "24\tPAPUA\tMERAUKE\tSEMANGGA\tSEMANGGA\t140.4686667\t-8.409777778\t1\t1\t(1-5 hari) Sangat Pendek",
            "25\tPAPUA\tMERAUKE\tTANAH MIRING\tKLIMATOLOGI TANAH MIRING-MERAUKE\t140.5016667\t-8.368888889\t1\t1\t(1-5 hari) Sangat Pendek",
            "26\tPAPUA\tTIMIKA\tIWAKA\tIWAKA\t136.6315556\t-4.450222222\t1\t1\t(1-5 hari) Sangat Pendek",
            "27\tPAPUA\tASMAT\tAGAST\tAGATS\t138.429\t-6.006166667\tH\t7\tHujan",
            "28\tPAPUA\tASMAT\tATSJ\tATSJ\t138.6422222\t-5.8225\tH\t7\tHujan",
            "29\tPAPUA\tBOVEN DIGOEL\t\tMINDIPTANA_BARU\t140.7021389\t-5.875277778\tH\t7\tHujan",
            "30\tPAPUA\tBOVEN DIGOEL\tMANDOBO\tMANDOBO\t140.3052778\t-6.086666667\tH\t7\tHujan",
            "31\tPAPUA\tMERAUKE\tKURIK\tWAPEKO\t140.3751667\t-8.258555556\tH\t7\tHujan",
            "32\tPAPUA\tMERAUKE\tULILIN\tBUPUL\t140.7876667\t-7.485472222\tH\t7\tHujan",
        ]);
    }

    public function test_admin_can_bulk_import_and_update_32_hth_rows_from_excel(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        // Pre-existing station with rounded 4-decimal coordinates and old HTH value
        HthObservation::create([
            'station_name' => 'Sukamaju',
            'district' => 'Merauke',
            'subdistrict' => 'Malind',
            'latitude' => -8.24417,
            'longitude' => 140.1944,
            'days' => 2,
            'classification' => '1–5 hari',
            'updated_date' => '2026-12-01',
        ]);

        // Extra obsolete station to test replace_all sync later
        HthObservation::create([
            'station_name' => 'Pos Lama',
            'district' => 'Merauke',
            'subdistrict' => 'Merauke',
            'latitude' => -8.5000,
            'longitude' => 140.4000,
            'days' => 10,
            'classification' => '6–10 hari',
            'updated_date' => '2026-11-30',
        ]);

        $response = $this->actingAs($admin)->post('/adm-staklim-papsel/pos-hth/impor-cepat', [
            'raw_data' => $this->sampleTsv32Rows(),
            'updated_date' => '2026-12-07',
        ]);

        $response->assertRedirect('/adm-staklim-papsel?tab=pos-hth');
        $response->assertSessionHas('success');

        // 1 updated (Sukamaju) + 31 newly added + 1 Pos Lama untouched = 33 total
        $this->assertSame(33, HthObservation::count());

        $sukamaju = HthObservation::where('station_name', 'Sukamaju')->first();
        $this->assertNotNull($sukamaju);
        $this->assertSame(6, $sukamaju->days);
        $this->assertSame('6–10 hari', $sukamaju->classification);

        $mindiptana = HthObservation::where('station_name', 'MINDIPTANA_BARU')->first();
        $this->assertNotNull($mindiptana);
        $this->assertSame('Boven Digoel', $mindiptana->district);
        $this->assertNull($mindiptana->subdistrict);
        $this->assertSame(0, $mindiptana->days);
        $this->assertSame('Hujan', $mindiptana->classification);

        // Now test replace_all mode: Pos Lama should be removed, leaving exact 32 rows
        $replaceResponse = $this->actingAs($admin)->post('/adm-staklim-papsel/pos-hth/impor-cepat', [
            'raw_data' => $this->sampleTsv32Rows(),
            'updated_date' => '2026-12-07',
            'replace_all' => '1',
        ]);

        $replaceResponse->assertRedirect('/adm-staklim-papsel?tab=pos-hth');
        $this->assertSame(32, HthObservation::count());
        $this->assertNull(HthObservation::where('station_name', 'Pos Lama')->first());
    }

    public function test_non_admin_cannot_access_bulk_hth_import(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'user'])->save();

        $this->actingAs($user)
            ->post('/adm-staklim-papsel/pos-hth/impor-cepat', [
                'raw_data' => $this->sampleTsv32Rows(),
            ])
            ->assertForbidden();
    }

    public function test_bulk_import_auto_corrects_swapped_bujur_lintang_in_new_template(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $templateWithSwappedRows = implode("\n", [
            "NO\tPROPINSI\tKABUPATEN\tKECAMATAN\tSTASIUN\tBUJUR\tLINTANG\tHTH\tKRITERIA\tKETERANGAN",
            "1\tPAPUA\tMERAUKE\tKIMAAM\tKIMAAM\t138.8645556\t-7.986305556\t9\t2\t(6-10 hari) Pendek",
            "2\tPAPUA\tMERAUKE\tNAUKENJERAI\tONGGAYA\t140.5627778\t-8.698722222\t7\t2\t(6-10 hari) Pendek",
            "3\tPAPUA\tMERAUKE\tMERAUKE\tAMUN KAY\t140.4689722\t-8.409972222\t7\t2\t(6-10 hari) Pendek",
            "4\tPAPUA\tASMAT\tAGAST\tAGATS\t138.429\t-6.006166667\t3\t1\t(1-5 hari) Sangat Pendek",
            "5\tPAPUA\tASMAT\tATSJ\tATSJ\t-5.8225\t138.6422222\t2\t1\t(1-5 hari) Sangat Pendek",
            "6\tPAPUA\tMAPPI\tASSUE\tASSUE_MAPPI\t139.14\t-6.125\t3\t1\t(1-5 hari) Sangat Pendek",
            "7\tPAPUA\tMERAUKE\tULILIN\tULILIN\t140.6626667\t-7.325277778\t3\t1\t(1-5 hari) Sangat Pendek",
            "8\tPAPUA\tTIMIKA\tIWAKA_2\tIWAKA_2\t136.6891111\t-4.362888889\t3\t1\t(1-5 hari) Sangat Pendek",
            "9\tPAPUA\tBOVEN DIGOEL\tMANDOBO\tMANDOBO\t140.3052778\t-6.086666667\t2\t1\t(1-5 hari) Sangat Pendek",
            "10\tPAPUA\tBOVEN DIGOEL\tMANDOBO\tMETEOROLOGI TANAH MERAH\t140.3\t-6.099972222\t2\t1\t(1-5 hari) Sangat Pendek",
            "11\tPAPUA\tBOVEN DIGOEL\tJAIR\tASIKIE\t140.4231944\t-6.642\t2\t1\t(1-5 hari) Sangat Pendek",
            "12\tPAPUA\tBOVEN DIGOEL\tARIMOP\tARIMOP\t140.5586111\t-5.743305556\t2\t1\t(1-5 hari) Sangat Pendek",
            "13\tPAPUA\tMERAUKE\tJAGEBOB\tMIMIBARU\t140.8014722\t-8.187194444\t2\t1\t(1-5 hari) Sangat Pendek",
            "14\tPAPUA\tBOVEN DIGOEL\t\tMINDIPTANA_BARU\t140.7021389\t-5.875277778\t1\t1\t(1-5 hari) Sangat Pendek",
            "15\tPAPUA\tMERAUKE\tKURIK\tSALOR INDAH\t140.3601944\t-8.2455\t1\t1\t(1-5 hari) Sangat Pendek",
            "16\tPAPUA\tMERAUKE\tMALIND\tKUMBE\t140.2565833\t-8.3485\t1\t1\t(1-5 hari) Sangat Pendek",
            "17\tPAPUA\tMERAUKE\tSEMANGGA\tSEMANGGA\t140.4686667\t-8.409777778\t1\t1\t(1-5 hari) Sangat Pendek",
            "18\tPAPUA\tMERAUKE\tMERAUKE\tMETEOROLOGI MERAUKE\t140.3699722\t-8.47\t1\t1\t(1-5 hari) Sangat Pendek",
            "19\tPAPUA\tMERAUKE\tTUBANG\tTUBANG\t139.1090556\t-8.125388889\t1\t1\t(1-5 hari) Sangat Pendek",
            "20\tPAPUA\tMERAUKE\tULILIN\tBUPUL\t140.7876667\t-7.485472222\t1\t1\t(1-5 hari) Sangat Pendek",
            "21\tPAPUA\tMERAUKE\tANIMHA\tWAYAUW\t-7.974111111\t140.4541389\tH\t7\tHujan",
            "22\tPAPUA\tMERAUKE\tJAGEBOB\tJAGEBOB\t-8.055083333\t140.7586667\tH\t7\tHujan",
            "23\tPAPUA\tMERAUKE\tJAGEBOB\tJAGEBOB 11\t-7.828\t140.74\tH\t7\tHujan",
            "24\tPAPUA\tMERAUKE\tKURIK\tWAPEKO\t-8.258555556\t140.3751667\tH\t7\tHujan",
            "25\tPAPUA\tMERAUKE\tKURIK\tWONOREJO\t-8.243\t140.2678611\tH\t7\tHujan",
            "26\tPAPUA\tMERAUKE\tMALIND\tSUKAMAJU\t-8.244166667\t140.1943889\tH\t7\tHujan",
            "27\tPAPUA\tMERAUKE\tMUTING\tALFASERA 2\t-7.405944444\t140.5920556\tH\t7\tHujan",
            "28\tPAPUA\tMERAUKE\tOKABA\tOKABA\t-8.088527778\t139.7158333\tH\t7\tHujan",
            "29\tPAPUA\tMERAUKE\tSOTA\tSOTA\t-8.428666667\t140.9980278\tH\t7\tHujan",
            "30\tPAPUA\tMERAUKE\tTANAH MIRING\tKLIMATOLOGI TANAH MIRING-MERAUKE\t-8.368888889\t140.5016667\tH\t7\tHujan",
            "31\tPAPUA\tTIMIKA\tIWAKA\tIWAKA\t-4.450222222\t136.6315556\tH\t7\tHujan",
            "32\tPAPUA\tTIMIKA\tMIMIKA BARU\tMETEOROLOGI TIMIKA\t-4.75\t136.55\tH\t7\tHujan",
        ]);

        $response = $this->actingAs($admin)->post('/adm-staklim-papsel/pos-hth/impor-cepat', [
            'raw_data' => $templateWithSwappedRows,
            'updated_date' => '2026-12-11',
            'replace_all' => '1',
        ]);

        $response->assertRedirect('/adm-staklim-papsel?tab=pos-hth');
        $response->assertSessionHasNoErrors();
        $this->assertSame(32, HthObservation::count());

        $atsj = HthObservation::where('station_name', 'Atsj')->first();
        $this->assertNotNull($atsj);
        $this->assertEqualsWithDelta(-5.8225, $atsj->latitude, 0.0001);
        $this->assertEqualsWithDelta(138.642222, $atsj->longitude, 0.0001);
        $this->assertSame(2, $atsj->days);

        $wayauw = HthObservation::where('station_name', 'Wayauw')->first();
        $this->assertNotNull($wayauw);
        $this->assertEqualsWithDelta(-7.974111, $wayauw->latitude, 0.0001);
        $this->assertEqualsWithDelta(140.454139, $wayauw->longitude, 0.0001);
        $this->assertSame(0, $wayauw->days);
        $this->assertSame('Hujan', $wayauw->classification);
    }

    public function test_hth_observations_include_category_colors_in_dashboard_json(): void
    {
        HthObservation::create([
            'station_name' => 'Kimaam',
            'district' => 'Merauke',
            'subdistrict' => 'Kimaam',
            'latitude' => -7.986306,
            'longitude' => 138.864556,
            'days' => 9,
            'classification' => HthObservation::computeClassification(9),
            'updated_date' => '2026-12-11',
        ]);

        HthObservation::create([
            'station_name' => 'Wayauw',
            'district' => 'Merauke',
            'subdistrict' => 'Animha',
            'latitude' => -7.974111,
            'longitude' => 140.454139,
            'days' => 0,
            'classification' => HthObservation::computeClassification(0),
            'updated_date' => '2026-12-11',
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('"color":"#facc15"', false);
        $response->assertSee('"color":"#0e4429"', false);
    }
}
