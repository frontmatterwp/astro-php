<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6468 {
public static function f6468($l0, $l1) {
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
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 32; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l3 !== (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 4294967248) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t8 = ($l4 === 0);
if ($t8) { break 2; }
$l5 = ($l5 + 48) & 0xFFFFFFFF;
$t9 = C6624::f6624($l5, $l3);
$l6 = $t9;
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$t10 = $l6;
if ($t10) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l0 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$l2 = (int)((($l3 | $l4) === 0));
$t13 = ($l3 === 0);
if ($t13) { break 1; }
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = C6625::f6625($l3, $l4);
$l2 = $t15;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
