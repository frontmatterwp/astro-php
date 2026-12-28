<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6514 {
public static function f6514($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967272) & 0xFFFFFFFF;
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t5 = ($l4 === 0);
if ($t5) { break 2; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t6 = C6771::f6771($l5, $l3);
$l6 = $t6;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t7 = $l6;
if ($t7) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = C6281::f6281(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = $l0 + 32; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 32; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t10])) !== (ord($__astroCompiler_M[$t11])));
if ($t12) { break 1; }
$t13 = $l0 + 33; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 33; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l2 = (int)(((ord($__astroCompiler_M[$t13])) === (ord($__astroCompiler_M[$t14]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
