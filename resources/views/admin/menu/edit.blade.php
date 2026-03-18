@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Edit | SCMS
@endsection
@section('styles')

@endsection
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h4  text-primary">{{ $_panel }} Edit</h1>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.update', $data['menus']->id )}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="ibox-body">
                <div class="form-group col-md-12">
                    <?php
                    dm_menu_type_dropdown('', 'type', 'Menu Type', $data['type'], $data['menus']->type, $data['menus']->type);
                    if (isset($data['single_page']->title)) {
                        dm_post_dropdown('', 'page_unique_id', 'Pages', $data['pages'], $data['menus']->parameter, $data['single_page']->title);
                    }
                    if (isset($data['single_post']->title)) {
                        dm_post_dropdown('', 'post_unique_id', 'Posts', $data['posts'], $data['menus']->parameter, $data['single_post']->title);
                    }
                    if (isset($data['category']->title)) {
                        dm_category_dropdown('', 'category_id', 'Category', $data['categories'], $data['menus']->parameter, $data['category']->title);
                    }
                    dm_custom_link_hinput_update('text', 'link', "Custom Link", $data['menus']->url);

                    dm_menu_hinput_update('text', 'name', "Menu Name", $data['menus']->name); ?>

                    {{-- Existing language loop --}}
                    @foreach($data['lang'] as $lang)
                        <?php
                        // Find the name for this language from menus_name collection
                        $menu_name = '';
                        if (isset($menus_name[$lang->id])) {
                            $menu_name = $menus_name[$lang->id]->name;
                        }
                        dm_hidden('rows[' . $loop->index . '][lang_id]', $lang->id);
                        dm_menu_hinput_update('text', 'rows[' . $loop->index . '][lang_name]', "Menu Name (<strong>$lang->name</strong> )", $menu_name);
                        ?>
                    @endforeach

                    {{-- 🔥 Hardcoded Nepali field --}}
                    <?php
                        // Check if Nepali name exists
                        $nepali_name = '';
                        $nepali_lang_id = 2; // Nepali language ID
                        
                        // Check if Nepali exists in the menus_name collection
                        if (isset($menus_name[$nepali_lang_id])) {
                            $nepali_name = $menus_name[$nepali_lang_id]->name;
                        }
                        
                        dm_hidden('rows[99][lang_id]', $nepali_lang_id);
                        dm_menu_hinput_update('text', 'rows[99][lang_name]', "Menu Name (<strong>Nepali</strong> )", $nepali_name);
                    ?>

                    <?php
                    dm_menu_dropdown('', 'target', "Target", $data['target'], $data['menus']->target);
                    dm_hcheckbox('checkbox', 'status', 'Public', $data['menus']->status);
                    ?>
                </div>

                <!-- Buttons -->
                <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm"><i class="fa fa-undo"></i> Back</a>
                <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;"> <i class="fa fa-paper-plane"></i> Submit </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function menuTypeFunction() {
        var menu_type = document.getElementById("type").value;
        if (menu_type == "Page") {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").hide();
            $("#link_link").hide();
            $("#page_unique_id_Pages").show();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").hide();
        } else if (menu_type === "Post") {
            $("#post_unique_id_Posts").show();
            $("#category_id_Category").hide();
            $("#link_link").hide();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").hide();
        } else if (menu_type === "Category") {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").show();
            $("#link_link").hide();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").hide();
        } else if (menu_type === "Institute Page") {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").hide();
            $("#link_link").hide();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").show();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").hide();
        } else if (menu_type === "Faculty Page") {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").hide();
            $("#link_link").hide();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").show();
            $("#branch_id_Branch").hide();
        } else if (menu_type === "Branch") {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").hide();
            $("#link_link").hide();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").show();
        } else {
            $("#post_unique_id_Posts").hide();
            $("#category_id_Category").hide();
            $("#link_link").show();
            $("#page_unique_id_Pages").hide();
            $("#institute_unique_id_Institute").hide();
            $("#faculty_unique_id_Faculty").hide();
            $("#branch_id_Branch").hide();
        }
    }
    
    // Call the function on page load to set initial state
    $(document).ready(function() {
        menuTypeFunction();
    });
</script>
@endsection