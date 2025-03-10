<?php
namespace RCare\Org\OrgPackages\DomainFeatures\src\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RCare\Org\OrgPackages\DomainFeatures\src\Models\Domain;
use RCare\Org\OrgPackages\DomainFeatures\src\Models\Feature;
use Inertia\Inertia;
use Inertia\Response;

class DomainFeatureController extends Controller {
    // Show all domains
    public function index(): Response {
        return Inertia::render('Org/DomainFeature/DomainFeatureManager', [
            'domains' => Domain::with('features')->get(),
            'features' => Feature::all()
        ]);
    }

    // Store new domain
    public function store(Request $request) {
        $request->validate([
            'domain_name' => 'required|unique:domains',
            'description' => 'nullable|string',
        ]);

        Domain::create($request->all());
        return redirect()->route('domains.index');
    }

    // Update domain
    public function update(Request $request, Domain $domain) {
        $request->validate([
            'domain_name' => 'required|unique:domains,domain_name,' . $domain->id,
            'description' => 'nullable|string',
        ]);

        $domain->update($request->all());
        return redirect()->route('domains.index');
    }

    // Delete domain
    public function destroy(Domain $domain) {
        $domain->delete();
        return redirect()->route('domains.index');
    }
}
