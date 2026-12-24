use std::io::{self, BufRead, Write};
fn main() {
    for line in io::stdin().lock().lines() {
        let source: String = serde_json::from_str(&line.unwrap()).unwrap();
        println!("{}", astro_parser_poc::parse(&source));
        io::stdout().flush().unwrap();
    }
}
