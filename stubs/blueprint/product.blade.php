@extends('production/layout/layout')
@section('content')

<style>        
    table { border-collapse: collapse;}
    th { background-color: #e1e3d7; }    
    tr th{ text-align: center;}
    tr.border_top th { border: thin solid black; }
    tr.border_top td { border: thin solid black; }
    tr.border_right td { border-right: thin solid black; }    
</style>

<section class="content-header">
    <h1>
        Reports
        <small>-Monthly Factory Summary</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ url('/production') }}">Production</a></li>
        <li>Reports</li>        
        <li>Monthly Factory Summary</li>
        <li><a href="{!! URL::route('production.reports.factorysummary.show', array($uniquefact->id)) !!}">{!! $uniquefact->FactoryName !!}</a></li>
        <li class="active">Preview</li>        
    </ol>
</section>

<section class="content">    
    <div class="row" style="padding-left: 10px; padding-right: 10px;">
        @include('flash::message') 
        <div class="col-lg-12"> 
            <div class="box">
                <div class="box-header with-border">                            
                    <h4 style="text-align: center">Monthly Factory Summary(Daily Basis)<br>{!! $uniquefact->FactoryName !!}<br>{!! DateToMonth($month) !!}, {!! $year !!}<br><small>Report Date: {!! date('d-m-Y', strtotime($dts)) !!}</small></h4>
                    <div class="pull-right no-print" style="margin-top: -35px;"> 
                        <div class="btn-toolbar">
                            <a href="{!! URL::route('production.reports.factorysummary.show', array($uniquefact->id)) !!}" class="btn btn-primary"> <span class="glyphicon glyphicon-arrow-left"></span>&nbsp;Back </a>
                            <input type="button" value="PRINT" onclick="printPage();" class="btn btn-bitbucket"></input>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    @if($productions->count() ) 
                        <table class="table table-striped table-bordered text-center" id="forexcel">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Allocated Machine</th>
                                    <th>Running Machine</th>
                                    @if($uniquefact->id == 1)
                                    <th>#of Employees</th>
                                    @endif
                                    <th>Average SMV</th>
                                    <th>Total Available SMV</th> 
                                    <th>Total Target SMV</th> 
                                    <th>Total Produced SMV</th> 
                                    <th>Average Wages/ Pcs(BDT)</th>
                                    <th>Total Expensed Wages (BDT)</th>   
                                    <th>Total Earned Wages (BDT)</th>
                                    <th>Total Production Target (Pcs)</th>
                                    <th>Total Production Done (Pcs)</th>
                                    <th>Target Achieved (%)</th>
                                    <th>Factory Efficiency(%)</th>  
                                    <th>Total W.I.P (Pcs)</th>
                                    <th>Avg. Production /Hour</th>   
                                    <th>Loss/Profit @Total Wages (BDT)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $counter=0;
                                    $empcounter=0; $totalmc=0; $totalemp=0; $totaltargetsmv=0; $totaltarget=0; $totalproduction=0; $totalproducedsmv=0; $totaltargetsmv=0;  $totalavailsmv=0; $totalwages=0; $totalearned=0; $totaleff=0; $totalwip=0; $totalhpur=0;?>
                                @foreach($productions as $production)
                                <?php
                                    $dollar=GetFactoryPerMinuteCost($uniquefact->id, $production->Date);
                                    $cmrate=GetFactoryCMRate($uniquefact->id, $production->Date);
                                    $counter++; $production->NoofEmp > 0 ? $empcounter++ : 0 ;
                                ?>
                                <tr>
                                    <?php 
                                        $totalmc+=$production->RunningMachine; $totaltargetsmv+=$production->TargetSMV; $totaltarget+=$production->Target; $totalproduction+=$production->Production;
                                        $totalavailsmv+= $production->ProducedSMV/$production->Efficiency*100; $totalproducedsmv+=$production->ProducedSMV; $totalwages+=$production->ExpensedWages; $totalearned+=$production->EarnedWages; $totaleff+=$production->Efficiency;
                                        $totalwip+=$production->WIP; $totalhpur+=$production->WorkHour;  $totalemp+=$production->NoofEmp;
                                    ?>
                                    <td>{!! date('d-m-Y', strtotime($production->Date)) !!}</td>
                                    <td>{!! number_format($production->AlocatedMachine) !!}</td>
                                     @if($production->RunningMachine > $production->AlocatedMachine )
                                    <td style="color: red;">{!! number_format($production->RunningMachine) !!}</td>
                                    @else
                                    <td>{!! number_format($production->RunningMachine) !!}</td>
                                    @endif
                                    
                                    @if($uniquefact->id == 1)
                                    <td>{!! number_format($production->NoofEmp) !!}</td>
                                     @endif
                                    
                                    <td>{!! number_format($production->TargetSMV/$production->Target, 2) !!}</td>
                                    
                                    
                                    <td>{!! number_format($production->ProducedSMV/$production->Efficiency*100) !!}</td>
                                    <td>{!! number_format($production->TargetSMV, 2) !!}</td>  
                                    <td>{!! number_format($production->ProducedSMV, 2) !!}</td>  
                                    <td>
                                        @if(($production->ExpensedWages/$production->Production) > ($production->TargetSMV/$production->Target)*$dollar*$cmrate )
                                        <p style="margin: 0; color: red;">{!! number_format($production->ExpensedWages/$production->Production, 2) !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format($production->ExpensedWages/$production->Production, 2) !!}</p>
                                        @endif
                                    </td>                                                                    
                                    <td>
                                        @if(($production->ExpensedWages/$production->Production) > ($production->TargetSMV/$production->Target)*$dollar*$cmrate )
                                        <p style="margin: 0; color: red;">{!! number_format($production->ExpensedWages, 2) !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format($production->ExpensedWages, 2) !!}</p>
                                        @endif
                                    </td>
                                    <td>{!! number_format($production->EarnedWages, 2) !!}</td>
                                    <td>{!! number_format($production->Target) !!}</td>
                                    <td>{!! number_format($production->Production) !!}</td>
                                    <td>@if($production->Target!=0) {!! number_format(($production->Production/$production->Target)*100, 2); !!}% @else - @endif</td>
                                    <td>{!! number_format($production->Efficiency, 2) !!} %</td>                                                                     
                                    <td>{!! number_format($production->WIP) !!}<?php $facwip=$production->WIP; ?></td>                                                                    
                                    <td>@if($production->WorkHour!=0) {!! number_format(($production->Production/$production->WorkHour)); !!} @else - @endif</td>
                                    <td>
                                        @if($production->ExpensedWages > $production->EarnedWages)
                                        <p style="margin: 0; color: red;">{!! number_format(abs($production->ExpensedWages - $production->EarnedWages), 2); !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format(abs($production->ExpensedWages - $production->EarnedWages), 2); !!}</p>
                                        @endif
                                    </td>                                                                
                                </tr>
                                @endforeach
                                <tr class="border_top"  style="font-weight: 600; line-height: 1.8em; font-size: 13px; font-style: italic;">
                                    <td>Summary</td>                                                                
                                    <td></td>
                                    <td>{!! number_format($totalmc/$counter) !!}</td>
                                    
                                    @if($uniquefact->id == 1)
                                    <td>@if($empcounter) {!! number_format($totalemp/$empcounter) !!} @endif</td>
                                    @endif
                                    <td>{!! number_format($totaltargetsmv/$totaltarget, 2) !!}</td>
                                    <td>{!! number_format($totalavailsmv) !!}</td>
                                    <td>{!! number_format($totaltargetsmv, 2) !!}</td>
                                    <td>{!! number_format($totalproducedsmv, 2) !!}</td>
                                    <td>
                                        @if(($totalwages/$totalproduction) > ($totaltargetsmv/$totaltarget)*$dollar*$cmrate )
                                        <p style="margin: 0; color: red;">{!! number_format($totalwages/$totalproduction, 2) !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format($totalwages/$totalproduction, 2) !!}</p>
                                        @endif
                                    </td>
                                    <td>
                                        @if(($totalwages/$totalproduction) > ($totaltargetsmv/$totaltarget)*$dollar*$cmrate )
                                        <p style="margin: 0; color: red;">{!! number_format($totalwages, 2) !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format($totalwages, 2) !!}</p>
                                        @endif
                                    </td>
                                    <td>{!! number_format($totalearned, 2) !!}</td>
                                    <td>{!! number_format($totaltarget) !!}</td>
                                    <td>{!! number_format($totalproduction) !!}</td>
                                    <td>{!! number_format(($totalproduction/$totaltarget)*100, 2) !!}%</td>
                                    <td>{!! number_format($totaleff/$counter, 2) !!}%</td>
                                    <td>{!! number_format($facwip) !!}</td>
                                    <td>{!! number_format($totalproduction/$totalhpur) !!}</td>
                                    <td>
                                        @if($totalwages > $totalearned)
                                        <p style="margin: 0; color: red;">{!! number_format(abs($totalwages - $totalearned), 2); !!}</p>
                                        @else
                                        <p style="margin: 0; color: green;">{!! number_format(abs($totalwages - $totalearned), 2); !!}</p>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    @else 
                    <div style="font-size: 15px; text-align: center; color: darkorange">No Information Found With Provided Data Combination</div>
                    @endif
                </div>
            </div>    
        </div>
    </div>
</section>

<script language="javascript">
    function printPage() {
        window.print();
    }
    
    
    $('#forexcel').DataTable({
        'paging'      : false,
        'lengthChange': false,
        'searching'   : true,
        'ordering'    : false,
        'dom': 'Bfrtip',
        'buttons': [
            {                    
                'extend': 'excelHtml5',
                title : 'Running Orders With Print And Embroidery'
            }
        ]
    });
    
</script>

@stop
