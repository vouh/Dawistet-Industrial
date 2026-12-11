<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\WhyChooseCard;
use App\Support\InputRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Home page "Why Choose Us" cards, managed from Settings. */
class WhyChooseCardController extends Controller
{
    use StoresImages;

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, 'why_card');
        $data['sort_order'] = (int) WhyChooseCard::max('sort_order') + 1;
        $data['icon'] = WhyChooseCard::DEFAULT_ICON;

        $card = WhyChooseCard::create($data);

        return back()->with('status', "Card “{$card->title}” added")->with('settings_modal', 'why_cards');
    }

    public function update(Request $request, WhyChooseCard $whyChooseCard): RedirectResponse
    {
        $whyChooseCard->update($this->validated($request, 'why_card_'.$whyChooseCard->id, $whyChooseCard));

        return back()->with('status', "“{$whyChooseCard->title}” updated")->with('settings_modal', 'why_cards');
    }

    public function destroy(WhyChooseCard $whyChooseCard): RedirectResponse
    {
        $this->deleteStoredImage($whyChooseCard);
        $whyChooseCard->delete();

        return back()->with('status', "Card “{$whyChooseCard->title}” deleted")->with('settings_modal', 'why_cards');
    }

    private function validated(Request $request, string $bag, ?WhyChooseCard $card = null): array
    {
        $request->merge([
            'title' => trim((string) $request->input('title')),
            'description' => trim((string) $request->input('description')),
        ]);

        $data = $request->validateWithBag($bag, [
            'title' => InputRules::text('80', required: true),
            'description' => InputRules::text('200', required: true),
            ...$this->imageRules(),
        ]);

        return $this->withImage($request, $data, $card, 'why-choose-cards');
    }
}
