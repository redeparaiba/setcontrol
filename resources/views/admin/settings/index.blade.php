@extends('adminlte::page')

@section('title', 'Configurações')

@section('content_header')
    <h1>Configurações do Sistema</h1>
@stop

@section('content')
<div class="sc-settings-form-wrap">
<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cog"></i> Configurações Gerais</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="site_name">Nome do Sistema</label>
                        <input type="text" name="settings[site_name]" id="site_name" 
                               class="form-control" 
                               value="{{ $settings['site_name'] ?? 'SetCon' }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_description">Descrição</label>
                        <textarea name="settings[site_description]" id="site_description" 
                                  class="form-control" rows="2">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">E-mail de Contato</label>
                        <input type="email" name="settings[contact_email]" id="contact_email" 
                               class="form-control" 
                               value="{{ $settings['contact_email'] ?? '' }}">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar"></i> Configurações de Reservas</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="reservation_advance_days">Antecedência Máxima (dias)</label>
                        <input type="number" name="settings[reservation_advance_days]" id="reservation_advance_days" 
                               class="form-control" min="1" max="365"
                               value="{{ $settings['reservation_advance_days'] ?? 30 }}">
                        <small class="text-muted">Quantos dias no futuro uma reserva pode ser feita</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="reservation_max_duration">Duração Máxima (horas)</label>
                        <input type="number" name="settings[reservation_max_duration]" id="reservation_max_duration" 
                               class="form-control" min="1"
                               value="{{ $settings['reservation_max_duration'] ?? 72 }}">
                        <small class="text-muted">Duração máxima de uma reserva em horas</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="require_approval_kits"
                                   name="settings[require_approval_kits]" value="1"
                                   {{ ($settings['require_approval_kits'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="require_approval_kits">
                                Reservar Kits requer aprovação
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="require_approval_itens"
                                   name="settings[require_approval_itens]" value="1"
                                   {{ ($settings['require_approval_itens'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="require_approval_itens">
                                Reservar Itens requer aprovação
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-shield"></i> Configurações de Segurança</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="max_login_attempts">Máximo de Tentativas de Login</label>
                        <input type="number" name="settings[max_login_attempts]" id="max_login_attempts" 
                               class="form-control" min="1" max="10"
                               value="{{ $settings['max_login_attempts'] ?? 5 }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="lockout_duration">Duração do Bloqueio (minutos)</label>
                        <input type="number" name="settings[lockout_duration]" id="lockout_duration" 
                               class="form-control" min="1"
                               value="{{ $settings['lockout_duration'] ?? 30 }}">
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="google_oauth_enabled"
                                   name="settings[google_oauth_enabled]" value="1"
                                   {{ ($settings['google_oauth_enabled'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="google_oauth_enabled">
                                Login com Google (OAuth)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bell"></i> Configurações de Notificações</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="email_notifications" 
                                   name="settings[email_notifications]" value="1" 
                                   {{ ($settings['email_notifications'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="email_notifications">
                                Enviar notificações por e-mail
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="notify_on_reservation" 
                                   name="settings[notify_on_reservation]" value="1" 
                                   {{ ($settings['notify_on_reservation'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="notify_on_reservation">
                                Notificar ao criar reserva
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="notify_on_issue" 
                                   name="settings[notify_on_issue]" value="1" 
                                   {{ ($settings['notify_on_issue'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="notify_on_issue">
                                Notificar ao reportar problema
                            </label>
                        </div>
                    </div>

                    <div class="form-group">                                             
                        <label for="mail_provider">Provedor de Email</label>
                        <select class="form-control" id="mail_provider" name="settings[mail_provider]" required>
                            <option value="">Selecione</option>
                            @foreach($providers as $provider)
                            <option value="{{$provider}}" {{ $settings['mail_provider'] == $provider ? 'selected' : '' }}>{{$provider}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Salvar
        </button>
    </div>
</form>
</div>
@stop
