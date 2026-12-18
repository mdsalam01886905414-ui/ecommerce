<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** একই পণ্যে একই ইউজার একবারই রিভিউ দিতে পারবে — আগেরটা আপডেট হবে */
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.between' => '১ থেকে ৫ এর মধ্যে রেটিং দিন।',
        ]);

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => auth()->id()],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null],
        );

        return back()->with('status', 'আপনার রিভিউ প্রকাশিত হয়েছে।');
    }

    public function update(Request $request, Review $review)
    {
        $this->authorizeReview($review);

        $data = $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500',
        ], [
            'rating.between' => '১ থেকে ৫ এর মধ্যে রেটিং দিন।',
        ]);

        $review->update(['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]);

        return back()->with('status', 'রিভিউ আপডেট হয়েছে।');
    }

    public function destroy(Review $review)
    {
        $this->authorizeReview($review);

        $review->delete();

        return back()->with('status', 'রিভিউ মুছে ফেলা হয়েছে।');
    }

    private function authorizeReview(Review $review): void
    {
        abort_unless($review->user_id === auth()->id(), 403);
    }
}
