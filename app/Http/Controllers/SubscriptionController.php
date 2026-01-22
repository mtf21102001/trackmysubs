<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Category;
use App\Models\NotificationSetting;
use App\Services\CurrencyService;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SubscriptionController extends Controller
{
  use AuthorizesRequests;

  protected $currencyService;

  public function __construct(CurrencyService $currencyService)
  {
    $this->currencyService = $currencyService;
    $this->authorizeResource(Subscription::class, 'subscription');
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
  public function store(StoreSubscriptionRequest $request)
  {
    $validated = $request->validated();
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
  public function update(UpdateSubscriptionRequest $request, Subscription $subscription)
  {
    $subscription->update($request->validated());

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
    // Authorization is handled by authorizeResource, but updateField is not a standard resource method.
    $this->authorize('update', $subscription);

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
    // Authorization is handled by authorizeResource, but toggleArchive is not a standard resource method.
    $this->authorize('update', $subscription);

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
