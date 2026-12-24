mod ast_comments;
mod diagnostic;
use diagnostic::{Diagnostic, DiagnosticSeverity};
use oxc_allocator::Allocator;
use oxc_ast_visit::{VisitMut, utf8_to_utf16::Utf8ToUtf16};
use oxc_estree::{CompactTSSerializer, ESTree};
use oxc_parser::{ParseOptions, Parser};
use oxc_span::SourceType;
use serde_json::json;

pub fn parse(source_text: &str) -> String {
    let allocator = Allocator::default();
    let mut ret = Parser::new(&allocator, source_text, SourceType::astro())
        .with_options(ParseOptions::default()).parse_astro();
    let diagnostics = Diagnostic::from_oxc_list(source_text, &ret.errors);
    let mut comments = ast_comments::collect(&ret.root, &ret.body_comments, source_text);
    if let Some(mut converter) = Utf8ToUtf16::new(source_text).converter() {
        converter.visit_astro_root(&mut ret.root);
        for comment in &mut comments { converter.convert_span(comment.span_mut()); }
    }
    let mut serializer = CompactTSSerializer::new(false);
    ast_comments::AstroRootWithComments { root: &ret.root, comments: &comments }.serialize(&mut serializer);
    let ast = serializer.into_string();
    let diagnostics: Vec<_> = diagnostics.into_iter().map(|d| json!({
        "severity": match d.severity { DiagnosticSeverity::Error => "error", DiagnosticSeverity::Warning => "warning", DiagnosticSeverity::Information => "information", DiagnosticSeverity::Hint => "hint" },
        "text": d.text, "hint": d.hint, "labels": d.labels.into_iter().map(|l| json!({
            "text": l.text, "start": l.start, "end": l.end, "line": l.line, "column": l.column
        })).collect::<Vec<_>>()
    })).collect();
    // Embed the upstream AST JSON as raw JSON rather than reserializing it.
    format!("{{\"ast\":{},\"diagnostics\":{}}}", ast, serde_json::to_string(&diagnostics).unwrap())
}

#[unsafe(no_mangle)]
pub extern "C" fn alloc(len: usize) -> *mut u8 {
    Box::into_raw(vec![0u8; len].into_boxed_slice()) as *mut u8
}
#[unsafe(no_mangle)]
pub unsafe extern "C" fn parse_json(ptr: *const u8, len: usize) -> *mut u8 {
    let bytes = unsafe { std::slice::from_raw_parts(ptr, len) };
    let source = std::str::from_utf8(bytes).unwrap();
    let mut json = parse(source).into_bytes();
    json.push(0);
    Box::into_raw(json.into_boxed_slice()) as *mut u8
}
