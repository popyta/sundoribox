<?php



namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // প্রথমে সব category create হবে
        $this->call([
            CategorySeeder::class,
        ]);

        // Banners create করা
        $this->call([
            BannerSeeder::class,
        ]);

        // এরপর dependent seeders
        $this->call([
            AirFreshenersSeeder::class,
            BabyLotionSeeder::class,
            BabyPowderSeeder::class,
            BabyShampooSeeder::class,
            BathBombsSeeder::class,
            BathSoapSeeder::class,
            BeautyBlenderSeeder::class,
            BlushHighlighterSeeder::class,
            BodyLotionSeeder::class,
            BodyMistSeeder::class,
            BodyScrubSeeder::class,
            BodyWashSeeder::class,
            CologneSeeder::class,
            ConditionerSeeder::class,
            CurlingIronSeeder::class,
            DeodorantSeeder::class,
            DeodorantSpraySeeder::class,
            DiaperCreamSeeder::class,
            DiffusersSeeder::class,
            EssentialOilsSeeder::class,
            EyeMakeupSeeder::class,
            FaceMakeupSeeder::class,
            FaceMaskSeeder::class,
            FaceWashSeeder::class,
            //FeminineCareSeeder::class,
            FootCreamSeeder::class,
            HairAccessoriesSeeder::class,
            HairColorSeeder::class,
            HairDryerSeeder::class,
            HairMaskSeeder::class,
            HairOilSeeder::class,
            HairSerumSeeder::class,
            HairStraightenerSeeder::class,
            HairStylingSeeder::class,
            HaircareCombosSeeder::class,
            HandCreamSeeder::class,
            HandSoapSeeder::class,
            HandWashSeeder::class,
            LipMakeupSeeder::class,
            LiquidSoapSeeder::class,
            MakeupBagsSeeder::class,
            MakeupBrushesSeeder::class,
            MakeupKitsSeeder::class,
            MakeupRemoverSeeder::class,
            MoisturizerSeeder::class,
            NailArtAccessoriesSeeder::class,
            NailPolishSeeder::class,
            NailRemoverSeeder::class,
            NailToolsSeeder::class,
            NightCreamSeeder::class,
            OralCareSeeder::class,
            PerfumeSeeder::class,
            PersonalCareCombosSeeder::class,
            SanitizerSeeder::class,
            ScentedCandlesSeeder::class,
            SerumSeeder::class,
            ShampooSeeder::class,
            ShowerGelSeeder::class,
            SkincareCombosSeeder::class,
            SunscreenSeeder::class,
            SupplementsSeeder::class,
            ToiletryKitsSeeder::class,
            TonerSeeder::class,
            TravelKitsSeeder::class,
            TravelMakeupSeeder::class,
            TravelSizeSkincareSeeder::class,
            VitaminsSeeder::class,
        ]);
    }
}