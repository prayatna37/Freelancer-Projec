@extends('layouts.app')

@section('title', 'Hire Freelancer')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Hire {{ $proposal->freelancer->name }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Project:</strong> {{ $proposal->job->title }}<br>
                            <strong>Proposal Amount:</strong> ${{ number_format($proposal->proposed_price, 2) }}
                        </div>

                        <form action="{{ route('proposals.hire', $proposal) }}" method="POST" id="hireForm">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label">Contract Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $proposal->job->title }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-flex justify-content-between">
                                    <span>Milestones</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addMilestone()">
                                        <i class="bi bi-plus-circle"></i> Add Milestone
                                    </button>
                                </label>

                                <div id="milestones-container">
                                    <!-- Initial Milestone -->
                                    <div class="milestone-row card mb-3 bg-light">
                                        <div class="card-body">
                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <input type="text" name="milestones[0][title]" class="form-control"
                                                        placeholder="Milestone Title" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="input-group">
                                                        <span class="input-group-text">$</span>
                                                        <input type="number" name="milestones[0][amount]"
                                                            class="form-control amount-input" placeholder="Amount" required
                                                            onchange="updateTotal()">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="date" name="milestones[0][due_date]" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <h5>Total: $<span id="totalAmount">0.00</span></h5>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-file-earmark-check"></i> Create Contract & Hire
                                </button>
                                <a href="{{ route('client.jobs.proposals', $proposal->job) }}"
                                    class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let milestoneCount = 1;

        function addMilestone() {
            const container = document.getElementById('milestones-container');
            const html = `
                <div class="milestone-row card mb-3 bg-light">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="text" name="milestones[${milestoneCount}][title]" class="form-control" placeholder="Milestone Title" required>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="milestones[${milestoneCount}][amount]" class="form-control amount-input" placeholder="Amount" required onchange="updateTotal()">
                                </div>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <input type="date" name="milestones[${milestoneCount}][due_date]" class="form-control">
                                <button type="button" class="btn btn-outline-danger" onclick="this.closest('.milestone-row').remove(); updateTotal()">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            milestoneCount++;
            updateTotal();
        }

        function updateTotal() {
            const inputs = document.querySelectorAll('.amount-input');
            let total = 0;
            inputs.forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            document.getElementById('totalAmount').textContent = total.toFixed(2);
        }
    </script>
@endsection