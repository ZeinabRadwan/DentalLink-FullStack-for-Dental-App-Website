<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    public function approve(Review $review): Review
    {
        $review->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        $this->recalculateReviewableRating($review);
        return $review->fresh();
    }

    public function reject(Review $review): Review
    {
        $review->update([
            'is_approved' => false,
            'approved_at' => null,
            'approved_by' => null,
        ]);
        $this->recalculateReviewableRating($review);
        return $review->fresh();
    }

    protected function recalculateReviewableRating(Review $review): void
    {
        $review->load('reviewable');
        if ($review->reviewable instanceof Product) {
            $review->reviewable->recalculateRating();
        }
    }
}
