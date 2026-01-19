<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Category;
use App\Models\NotificationSetting;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
  protected $currencyService;

  public function __construct(CurrencyService $currencyService)
  {
    $this->currencyService = $currencyService;
  }

  /**
   * Display a listing of active subscriptions
   */
  public function index(Request $request)
  {
    $query = auth()->user()->subscriptions()->with('category')->active();

    if ($request->has('category') && $request->category != '') {
      $query->where('category_id', $request->category);
    }

    $subscriptions = $query->orderBy('renewal_date', 'asc')->get();
    $categories = Category::all();

    $settings = auth()->user()->notificationSetting;
    $baseCurrency = $settings->default_currency ?? 'USD';
    $currencyService = $this->currencyService;

    return view('subscriptions.index', compact('subscriptions', 'categories', 'baseCurrency', 'currencyService'));
  }

  /**
   * Show the form for creating a new subscription
   */
  public function create()
  {
    $categories = Category::all();
    $settings = auth()->user()->notificationSetting;
    $defaultCurrency = $settings->default_currency ?? 'USD';

    return view('subscriptions.create', compact('categories', 'defaultCurrency'));
  }

  /**
   * Store a newly created subscription
   */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'nullable|string',
      'cost' => 'required|numeric|min:0',
      'currency' => 'required|string|max:3',
      'billing_cycle' => 'required|in:monthly,yearly,quarterly',
      'renewal_date' => 'required|date',
      'payment_method' => 'nullable|string|max:100',
      'category_id' => 'nullable|exists:categories,id',
      'license_key' => 'nullable|string',
    ]);

    $validated['user_id'] = auth()->id();

    auth()->user()->subscriptions()->create($validated);

    return redirect()->route('subscriptions.index')
      ->with('success', 'Subscription added successfully!');
  }

  /**
   * Display the specified subscription
   */
  public function show(Subscription $subscription)
  {
    if (request()->wantsJson() || request()->ajax()) {
      return response()->json($subscription->load('category'));
    }

    return view('subscriptions.show', compact('subscription'));
  }

  /**
   * Show the form for editing the subscription
   */
  public function edit(Subscription $subscription)
  {
    $categories = Category::all();
    return view('subscriptions.edit', compact('subscription', 'categories'));
  }

  /**
   * Update the specified subscription
   */
  public function update(Request $request, Subscription $subscription)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'nullable|string',
      'cost' => 'required|numeric|min:0',
      'currency' => 'required|string|max:3',
      'billing_cycle' => 'required|in:monthly,yearly,quarterly',
      'renewal_date' => 'required|date',
      'payment_method' => 'nullable|string|max:100',
      'category_id' => 'nullable|exists:categories,id',
      'license_key' => 'nullable|string',
    ]);

    $subscription->update($validated);

    return redirect()->route('subscriptions.index')
      ->with('success', 'Subscription updated successfully!');
  }

  /**
   * Remove the specified subscription
   */
  public function destroy(Subscription $subscription)
  {
    $subscription->delete();

    return redirect()->route('subscriptions.index')
      ->with('success', 'Subscription deleted successfully!');
  }

  /**
   * Display archived subscriptions
   */
  public function archive()
  {
    $subscriptions = auth()->user()->subscriptions()->with('category')->archived()->get();
    $settings = auth()->user()->notificationSetting;
    $baseCurrency = $settings->default_currency ?? 'USD';
    $currencyService = $this->currencyService;

    return view('subscriptions.archive', compact('subscriptions', 'baseCurrency', 'currencyService'));
  }

  /**
   * Update a specific field for inline editing
   */
  public function updateField(Request $request, Subscription $subscription)
  {
    $field = $request->input('field');
    $value = $request->input('value');

    // Basic validation depending on field
    $rules = [
      'name' => 'string|max:255',
      'cost' => 'numeric|min:0',
      'currency' => 'string|max:3',
      'billing_cycle' => 'in:monthly,yearly,quarterly',
      'renewal_date' => 'date',
      'custom_properties' => 'array',
    ];

    if (isset($rules[$field])) {
      $request->validate([$field => $rules[$field]]);
    }

    $subscription->update([$field => $value]);

    return response()->json([
      'success' => true,
      'message' => 'Field updated successfully',
      'subscription' => $subscription
    ]);
  }

  /**
   * Toggle archive status
   */
  public function toggleArchive(Subscription $subscription)
  {
    $subscription->update([
      'is_archived' => !$subscription->is_archived
    ]);

    $message = $subscription->is_archived
      ? 'Subscription archived successfully!'
      : 'Subscription restored successfully!';

    if (request()->wantsJson()) {
      return response()->json(['success' => true, 'message' => $message]);
    }

    return redirect()->back()->with('success', $message);
  }
}
