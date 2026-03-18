@extends('layouts.admin')

@section('title')
Admin {{ $_panel }} Add | SCMS
@endsection

@section('styles')
@endsection

@section('content')
@include('admin.section.flash_message_error')

<div class="row">
    <div class="col-lg-12">
        <!--breadcrumbs start -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.index')}}"><i class="fa fa-home"></i> Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route($_base_route.'.index')}}">{{ $_panel }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Create </li>
            </ol>
        </nav>
        <!--breadcrumbs end -->
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="ibox-body">
                <div class="form-group col-md-12">
                    <?php
                        // Dropdowns
                        dm_menu_type_dropdown('', 'type', 'Menu Type(<em style="color:red">*</em>)', $data['type']);
                        dm_post_dropdown('', 'page_unique_id', 'Pages', $data['pages']);
                        dm_post_dropdown('', 'post_unique_id', 'Posts', $data['posts']);
                        dm_category_dropdown('', 'category_id', 'Category', $data['categories']);
                        dm_custom_link_hinput('text', 'link', "Custom Link", 'link');
                        dm_menu_hinput('text', 'name', "Menu Name(<em style='color:red'>*</em>)", 'name');
                    ?>

                    @foreach($data['lang'] as $lang)
                        <?php 
                            dm_hidden('rows['.$loop->index.'][lang_id]', $lang->id);
                            dm_menu_hinput('text', 'rows['.$loop->index.'][lang_name]', 
                                "Menu Name (<strong>$lang->name</strong>)(<em style='color:red'>*</em>)", 
                                'rows.'.$loop->index.'.lang_name'); 
                        ?>
                    @endforeach

                    <?php
                        dm_hidden('parent_id', null);
                        dm_hidden('order', 1);
                        dm_menu_dropdown('', 'target', "Target(<em style='color:red'>*</em>)", $data['target']);
                        dm_hcheckbox('checkbox', 'status', 'Public');
                    ?>
                </div>

                <!-- Buttons -->
                <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm">
                    <i class="fa fa-undo"></i> Back
                </a>
                <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;">
                    <i class="fa fa-paper-plane"></i> Submit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function s() {
        var menu_type = document.getElementById("type").value;

        // Hide all first
        $("#post_unique_id_Posts").hide();
        $("#category_id_Category").hide();
        $("#link_link").hide();
        $("#page_unique_id_Pages").hide();
        $("#institute_unique_id_Institute").hide();
        $("#faculty_unique_id_Faculty").hide();
        $("#branch_id_Branch").hide();

        if (menu_type === "Page") {
            $("#page_unique_id_Pages").show();
        } else if (menu_type === "Post") {
            $("#post_unique_id_Posts").show();
        } else if (menu_type === "Category") {
            $("#category_id_Category").show();
        } else if (menu_type === "Institute Page") {
            $("#institute_unique_id_Institute").show();
        } else if (menu_type === "Faculty Page") {
            $("#faculty_unique_id_Faculty").show();
        } else if (menu_type === "Branch") {
            $("#branch_id_Branch").show();
        } else {
            $("#link_link").show();
        }
    }
</script>
@endsection
