use std::io::{Read,stdin};
fn main() {
    let filename=std::env::args().nth(1).unwrap_or_else(||"index.astro".to_string());
    let mut source=String::new();stdin().read_to_string(&mut source).unwrap();
    println!("{}",astro_compiler_php::compile(&source,&filename));
}
