use astro_codegen::{Diagnostic, DiagnosticSeverity, HoistedScriptType, TransformOptions, transform};
use oxc_allocator::Allocator;
use oxc_parser::{ParseOptions, Parser};
use oxc_span::SourceType;
use serde_json::{Value,json};

fn diagnostics(items: Vec<Diagnostic>) -> Vec<Value> {
    items.into_iter().map(|d| json!({
        "severity": match d.severity { DiagnosticSeverity::Error => "error", DiagnosticSeverity::Warning => "warning", DiagnosticSeverity::Information => "information", DiagnosticSeverity::Hint => "hint" },
        "text": d.text, "hint": d.hint, "labels": d.labels.into_iter().map(|l| json!({
            "text": l.text, "start": l.start, "end": l.end, "line": l.line, "column": l.column
        })).collect::<Vec<_>>()
    })).collect()
}

pub fn compile(source: &str, filename: &str) -> Value {
    let allocator=Allocator::default();
    let parsed=Parser::new(&allocator,source,SourceType::astro()).with_options(ParseOptions::default()).parse_astro();
    if !parsed.errors.is_empty() {
        return json!({"code":"","map":"","scope":"","css":[],"scripts":[],"hydratedComponents":[],"clientOnlyComponents":[],"serverComponents":[],"containsHead":false,"propagation":false,"styleError":[],"diagnostics":diagnostics(Diagnostic::from_oxc_list(source,&parsed.errors))});
    }
    let options=TransformOptions{
        filename:Some(filename.to_owned()),
        normalized_filename:Some(filename.to_owned()),
        internal_url:Some("@astrojs/runtime/compiler-runtime".to_owned()),
        resolve_path_provided:true,
        ..TransformOptions::default()
    };
    let result=transform(&allocator,source,options,&parsed.root);
    let components=|v:Vec<astro_codegen::TransformResultHydratedComponent>|v.into_iter().map(|c|json!({"exportName":c.export_name,"localName":c.local_name,"specifier":c.specifier,"resolvedPath":c.resolved_path})).collect::<Vec<_>>();
    json!({"code":result.code,"map":result.map,"scope":result.scope,"css":result.css,
      "scripts":result.scripts.into_iter().map(|s|json!({"type":match s.script_type {HoistedScriptType::Inline=>"inline",HoistedScriptType::External=>"external"},"code":s.code,"src":s.src})).collect::<Vec<_>>(),
      "hydratedComponents":components(result.hydrated_components),"clientOnlyComponents":components(result.client_only_components),"serverComponents":components(result.server_components),
      "containsHead":result.contains_head,"propagation":result.propagation,"styleError":result.style_error,"diagnostics":diagnostics(result.diagnostics)})
}
#[cfg(target_arch="wasm32")]
#[unsafe(no_mangle)]
pub extern "C" fn alloc(len: usize)->*mut u8 {
    Box::into_raw(vec![0u8;len.max(1)].into_boxed_slice()) as *mut u8
}
#[cfg(target_arch="wasm32")]
#[unsafe(no_mangle)]
/// # Safety
/// Input pointers must be valid allocations of the declared lengths.
pub unsafe extern "C" fn compile_json(ptr:*const u8,len:usize,name:*const u8,name_len:usize)->*mut u8 {
    let source=std::str::from_utf8(unsafe{std::slice::from_raw_parts(ptr,len)}).unwrap();
    let filename=std::str::from_utf8(unsafe{std::slice::from_raw_parts(name,name_len)}).unwrap();
    let mut out=serde_json::to_vec(&compile(source,filename)).unwrap();
    out.push(0);
    Box::into_raw(out.into_boxed_slice()) as *mut u8
}
