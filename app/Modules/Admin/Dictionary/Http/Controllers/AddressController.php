<?php

namespace App\Modules\Admin\Dictionary\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Modules\Admin\Dictionary\Http\Requests\Address\SearchAddressRequest;
use App\Modules\Admin\Dictionary\Http\Requests\Address\SortAddressRequest;
use App\Modules\Admin\Dictionary\Http\Requests\Address\AddressRequest;
use App\Modules\Admin\Dictionary\Http\Resources\Address\AddressListCollection;
use App\Modules\Admin\Dictionary\Http\Resources\Address\AddressResource;
use App\Models\Address;
use App\Modules\Admin\Dictionary\Services\AddressService;
use Illuminate\Http\JsonResponse;

class AddressController extends BaseController
{
    public function __construct(private readonly AddressService $service) {}

    public function list(SortAddressRequest $request): AddressListCollection
    {
        $data = $this->service->listAddresses($request->validated());
        return (new AddressListCollection($data['items']))
            ->additional($data['meta']);
    }

    public function search(SearchAddressRequest $request): JsonResponse
    {
        return $this->sendResponse(
            $this->service->searchForSelect2($request->validated())
        );
    }

    public function show(Address $address): AddressResource
    {
        return new AddressResource($address);
    }

    public function store(AddressRequest $request): AddressResource
    {
        return new AddressResource(
            $this->service->create($request->validated())
        );
    }

    public function update(AddressRequest $request, Address $address): AddressResource
    {
        return new AddressResource(
            $this->service->update($request->validated(), $address)
        );
    }

    public function destroy(Address $address): JsonResponse
    {
        return $this->sendResponse(
            $this->service->destroy($address->id)
        );
    }
}
