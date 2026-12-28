<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10753 {
public static function f10753($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = $l1;
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$l1 = ($l2 + 4294967264) & 0xFFFFFFFF;
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$l0 = ($l0 + 32) & 0xFFFFFFFF;
$t4 = ($l3 === 4294967295);
if ($t4) { continue 1; }
break;
}
} while (false);
return (int)(($l2 === 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
