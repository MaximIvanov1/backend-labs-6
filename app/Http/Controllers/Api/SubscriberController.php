<?php

namespace App\Http\Controllers\Api;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Subscribers", description: "API endpoints for managing subscribers")]
class SubscriberController extends Controller
{
    #[OA\Get(
        path: "/api/subscribers",
        summary: "List all subscribers",
        description: "Retrieve a list of all subscribers. Requires SubscriberApiViewer role.",
        security: [["bearerAuth" => []]],
        tags: ["Subscribers"],
        responses: [
            new OA\Response(
                response: 200,
                description: "List of subscribers",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "success"),
                        new OA\Property(property: "data", type: "array", items: new OA\Items(
                            properties: [
                                new OA\Property(property: "id", type: "integer"),
                                new OA\Property(property: "name", type: "string"),
                                new OA\Property(property: "email", type: "string", format: "email"),
                                new OA\Property(property: "phone", type: "string"),
                                new OA\Property(property: "created_at", type: "string", format: "date-time")
                            ]
                        )),
                        new OA\Property(property: "count", type: "integer")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Unauthorized"),
            new OA\Response(response: 403, description: "Forbidden - Missing SubscriberApiViewer role")
        ]
    )]
    public function index()
    {
        $this->authorize('viewAny', Subscriber::class);
        $subscribers = Subscriber::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Subscribers retrieved successfully',
            'data' => $subscribers,
            'count' => count($subscribers)
        ], 200);
    }

    #[OA\Post(
        path: "/api/subscribers",
        summary: "Create a new subscriber",
        security: [["bearerAuth" => []]],
        tags: ["Subscribers"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email"],
                properties: [
                    new OA\Property(property: "name", type: "string", example: "John Doe"),
                    new OA\Property(property: "email", type: "string", format: "email", example: "john@example.com"),
                    new OA\Property(property: "phone", type: "string", example: "+380123456789")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Subscriber created"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store(Request $request)
    {
        $this->authorize('create', Subscriber::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:subscribers,email',
            'phone' => 'nullable|string|max:20'
        ]);

        $subscriber = Subscriber::create($validated);
        return response()->json(['status' => 'success', 'data' => $subscriber], 201);
    }

    #[OA\Get(
        path: "/api/subscribers/{id}",
        summary: "Get subscriber by ID",
        security: [["bearerAuth" => []]],
        tags: ["Subscribers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Subscriber data"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function show($id)
    {
        $this->authorize('view', Subscriber::class);
        $subscriber = Subscriber::findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $subscriber], 200);
    }

    #[OA\Put(
        path: "/api/subscribers/{id}",
        summary: "Update subscriber",
        security: [["bearerAuth" => []]],
        tags: ["Subscribers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "email", type: "string"),
                    new OA\Property(property: "phone", type: "string")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Updated"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function update(Request $request, $id)
    {
        $this->authorize('update', Subscriber::class);
        $subscriber = Subscriber::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:subscribers,email,' . $id,
            'phone' => 'nullable|string|max:20'
        ]);

        $subscriber->update($validated);
        return response()->json(['status' => 'success', 'data' => $subscriber], 200);
    }

    #[OA\Delete(
        path: "/api/subscribers/{id}",
        summary: "Delete subscriber",
        security: [["bearerAuth" => []]],
        tags: ["Subscribers"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted"),
            new OA\Response(response: 404, description: "Not found")
        ]
    )]
    public function destroy($id)
    {
        $this->authorize('delete', Subscriber::class);
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->delete();
        return response()->json(['status' => 'success', 'message' => 'Deleted'], 200);
    }
}