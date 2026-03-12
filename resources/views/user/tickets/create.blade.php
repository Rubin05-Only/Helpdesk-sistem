@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Create New Ticket</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('user.tickets.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('user.tickets.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="" selected disabled>Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="urgency" class="form-label fw-bold">Urgency <span class="text-danger">*</span></label>
                            <select class="form-select @error('urgency') is-invalid @enderror" id="urgency" name="urgency" required>
                                <option value="Low" {{ old('urgency') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('urgency', 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('urgency') == 'High' ? 'selected' : '' }}>High</option>
                                <option value="Critical" {{ old('urgency') == 'Critical' ? 'selected' : '' }}>Critical</option>
                            </select>
                            @error('urgency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Problem Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6" required placeholder="Please describe your issue in detail...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="attachments" class="form-label fw-bold">Attachments (Optional)</label>
                        <input class="form-control @error('attachments.*') is-invalid @enderror @error('attachments') is-invalid @enderror" type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text">Max 5 files. Allowed formats: JPG, PNG, PDF. Max size per file: 5MB.</div>
                        @error('attachments') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        @error('attachments.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i> Submit Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card bg-light shadow-sm">
            <div class="card-header fw-bold">
                <i class="fas fa-info-circle text-primary me-1"></i> Guidelines
            </div>
            <div class="card-body small">
                <ul class="mb-0 ps-3 text-muted">
                    <li class="mb-2"><strong>Category:</strong> Choose the category that best matches your issue.</li>
                    <li class="mb-2"><strong>Urgency:</strong>
                        <ul>
                            <li>Low: Minor issue, doesn't affect work</li>
                            <li>Medium: Normal issue</li>
                            <li>High: Severely impacts ability to work</li>
                            <li>Critical: Entire system down</li>
                        </ul>
                    </li>
                    <li class="mb-2"><strong>Description:</strong> Be as detailed as possible to help IT Support resolve the issue quickly. Steps to reproduce the error are very helpful.</li>
                    <li><strong>Attachments:</strong> Please include screenshots of any error messages you see.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
