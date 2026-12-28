<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9504 {
public static function f9504($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 64) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l0 === 0);
if ($t2) { break 1; }
do {
$l2 = ($l1 + 4294967232) & 0xFFFFFFFF;
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
C7461::f7461($l2);
C7461::f7461(($l1 + 4294967244) & 0xFFFFFFFF);
C9288::f9288(($l1 + 4294967284) & 0xFFFFFFFF);
C9288::f9288($l1);
C7461::f7461(($l1 + 4294967256) & 0xFFFFFFFF);
break 3;
} while (false);
C8919::f8919(($l1 + 4294967236) & 0xFFFFFFFF);
break 2;
} while (false);
return;
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 76) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
