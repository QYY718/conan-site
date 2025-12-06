<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Character;

class CharacterSeeder extends Seeder
{
    public function run(): void
{
    $characters = [
        [
    'name' => 'Conan Edogawa',
    'image' => 'conan.webp',
    'description' => 'Originally Shinichi Kudo, a famous high school detective who was poisoned by the Black Organization and transformed into a child. Under the identity of Conan Edogawa, he hides at the Mouri Detective Agency, solving cases while searching for the organization.'
],
[
    'name' => 'Shinichi Kudo',
    'image' => 'shinichi.webp',
    'description' => 'A high school detective known as “The Savior of the Heisei Era.” Sharp and logical, with exceptional deduction skills. After being poisoned by the Black Organization, he shrinks into Conan.'
],
[
    'name' => 'Ran Mouri',
    'image' => 'ran.webp',
    'description' => 'Shinichi’s childhood friend. A kind, gentle, and strong-willed girl skilled in karate. She cares deeply for Shinichi, yet does not know Conan’s true identity.'
],
[
    'name' => 'Kogoro Mouri',
    'image' => 'kogoro.webp',
    'description' => 'A private detective known as “The Sleeping Kogoro.” His real deduction skills are ordinary, but with Conan’s secret help, he solves numerous cases, earning unexpected fame.'
],
[
    'name' => 'Hiroshi Agasa',
    'image' => 'agasa.webp',
    'description' => 'A neighbor and inventor. The only person who initially knows Conan’s true identity, he designs various useful detective gadgets to assist him.'
],

       [
    'name' => 'Ai Haibara',
    'image' => 'haibara.webp',
    'description' => 'Former Black Organization scientist known as “Sherry,” creator of the poison that shrank Shinichi. After escaping the organization and taking the antidote, she shrinks into a child and joins the Detective Boys, working together with Conan against the organization.'
],
[
    'name' => 'Ayumi Yoshida',
    'image' => 'ayumi.webp',
    'description' => 'A cheerful and kind girl in the Detective Boys. Energetic and optimistic, she often provides clues unintentionally during investigations.'
],
[
    'name' => 'Mitsuhiko Tsuburaya',
    'image' => 'mitsuhiko.webp',
    'description' => 'A logical and mature-minded member of the Detective Boys. He likes science and often acts reliable during investigations.'
],
[
    'name' => 'Genta Kojima',
    'image' => 'genta.webp',
    'description' => 'The muscle of the Detective Boys and the group’s biggest eater. Though sometimes impulsive, he is dependable and fiercely loyal to his friends.'
],


        [
    'name' => 'Sonoko Suzuki',
    'image' => 'sonoko.webp',
    'description' => 'Ran’s best friend. Straightforward, outgoing, and often brings Ran into unusual situations. She admires famous detectives.'
],
[
    'name' => 'Makoto Kyogoku',
    'image' => 'kyogoku.webp',
    'description' => 'A master martial artist who excels in unarmed combat. Sonoko’s boyfriend. Calm, serious, and extremely dependable in dangerous situations.'
],


        [
    'name' => 'Heiji Hattori',
    'image' => 'heiji.webp',
    'description' => 'A high school detective from Osaka, known as “The Great Detective of the West.” He often collaborates with Conan and is one of the few who eventually learns Conan’s true identity.'
],
[
    'name' => 'Kazuha Toyama',
    'image' => 'kazuha.webp',
    'description' => 'Heiji’s childhood friend and love interest. Skilled in martial arts and often acts as emotional support during investigations.'
],
[
    'name' => 'Kaito Kid',
    'image' => 'kaito-kid.webp',
    'description' => 'The legendary phantom thief. A master of disguise and illusion who often clashes intellectually with Conan during heists.'
],

        [
    'name' => 'Inspector Megure',
    'image' => 'megure.webp',
    'description' => 'A respected inspector from the Tokyo Metropolitan Police Department. Often works with Kogoro and Conan during investigations.'
],
[
    'name' => 'Wataru Takagi',
    'image' => 'takagi.webp',
    'description' => 'A kind and honest police officer. He works frequently with the Detective Boys, Ran, and Conan, often playing a major role in police cases.'
],
[
    'name' => 'Miwa Sato',
    'image' => 'sato.webp',
    'description' => 'A courageous and skilled policewoman. Highly trusted by her colleagues and often a key figure in major cases.'
],

       [
    'name' => 'Shuichi Akai',
    'image' => 'akai.webp',
    'description' => 'An elite FBI sniper. Calm, composed, and highly skilled. A major enemy of the Black Organization and one of their most wanted targets.'
],
[
    'name' => 'Toruu Amuro (Bourbon)',
    'image' => 'amuro.webp',
    'description' => 'A complex undercover agent. A café worker on the surface, but actually infiltrates the police and the Black Organization simultaneously.'
],
[
    'name' => 'Gin',
    'image' => 'gin.webp',
    'description' => 'A ruthless and cold-hearted executive of the Black Organization. He was responsible for poisoning Shinichi.'
],
[
    'name' => 'Vodka',
    'image' => 'vodka.webp',
    'description' => 'Gin’s loyal partner in the organization. Often assists in carrying out criminal operations and investigations.'
],

    ];

    foreach ($characters as $data) {
        Character::create($data);
    }
}

}
