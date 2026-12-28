<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6427 {
public static function f6427($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$l4 = 0;
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l5 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 3; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t7 = ($l5 === 0);
if ($t7) { break 3; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t8 = C6428::f6428($l3, $l2);
$l6 = $t8;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t9 = $l6;
if ($t9) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$t10 = $l3 | $l2;
if ($t10) { break 2; }
} while (false);
$l4 = 0;
$t11 = C6429::f6429(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l1 + 64; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 64; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t13])) !== (ord($__astroCompiler_M[$t14])));
if ($t15) { break 1; }
$t16 = C6273::f6273(($l0 + 56) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = $l0 + 65; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 65; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l4 = (int)(((ord($__astroCompiler_M[$t18])) === (ord($__astroCompiler_M[$t19]))));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
