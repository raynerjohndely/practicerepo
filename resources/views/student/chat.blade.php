@extends('layouts.student')

@section('title', 'Chat with ' . $landlord->name)

@section('content')
<div class="container mt-4">

    <h3 class="mb-3">
        Chat with: <strong>{{ $landlord->name }}</strong>
    </h3>

    <div class="row">
        <div class="col-md-4">

            <!-- DIRECT CHAT -->
            <div class="card card-primary card-outline direct-chat direct-chat-primary">
                <div class="card-header">
                    <h3 class="card-title">Direct Chat</h3>

                    <div class="card-tools">
                        <span title="New Messages" class="badge bg-primary">1</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" title="Contacts" data-widget="chat-pane-toggle">
                            <i class="fas fa-comments"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">

                    <!-- Chat Messages -->
                    <div class="direct-chat-messages">

                        <!-- Example: Message from Landlord -->
                        <div class="direct-chat-msg">
                            <div class="direct-chat-infos clearfix">
                                <span class="direct-chat-name float-left">{{ $landlord->name }}</span>
                                <span class="direct-chat-timestamp float-right">Just now</span>
                            </div>
                            <img class="direct-chat-img" src="{{ asset('images/default-user.png') }}" alt="User Image">
                            <div class="direct-chat-text">
                                Hello! How may I assist you?
                            </div>
                        </div>

                        <!-- Example: Student reply -->
                        <div class="direct-chat-msg right">
                            <div class="direct-chat-infos clearfix">
                                <span class="direct-chat-name float-right">{{ Auth::user()->name }}</span>
                                <span class="direct-chat-timestamp float-left">1 min ago</span>
                            </div>
                            <img class="direct-chat-img" src="{{ asset('images/default-user.png') }}" alt="User Image">
                            <div class="direct-chat-text">
                                Hi, I am interested in your boarding room!
                            </div>
                        </div>

                    </div>

                    <!-- Contacts Panel -->
                    <div class="direct-chat-contacts">
                        <ul class="contacts-list">
                            <li>
                                <a href="#">
                                    <img class="contacts-list-img" src="{{ asset('images/default-user.png') }}" alt="User">
                                    <div class="contacts-list-info">
                                        <span class="contacts-list-name">
                                            {{ $landlord->name }}
                                            <small class="contacts-list-date float-right">Today</small>
                                        </span>
                                        <span class="contacts-list-msg">Tap to open chat...</span>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Message Input -->
                <div class="card-footer">
                    <form action="#" method="post">
                        <div class="input-group">
                            <input type="text" name="message" placeholder="Type Message ..." class="form-control">
                            <span class="input-group-append">
                                <button type="submit" class="btn btn-primary">Send</button>
                            </span>
                        </div>
                    </form>
                </div>

            </div>
            <!-- END DIRECT CHAT -->

        </div>
    </div>

</div>
@endsection
