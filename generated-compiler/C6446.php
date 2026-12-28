<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6446 {
public static function f6446($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) === 31);
if ($t2) { break 1; }
$l3 = 0;
$t3 = (($l2 & 255) === 31);
if ($t3) { break 3; }
$t4 = C6447::f6447(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 2; }
break 3;
} while (false);
$l3 = 0;
$t6 = (($l2 & 255) !== 31);
if ($t6) { break 2; }
} while (false);
$l3 = 0;
$t7 = $l0 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ($l2 !== (unpack('V', $__astroCompiler_M, $t8)[1]));
if ($t9) { break 1; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t10 = $l0 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 4294967208) & 0xFFFFFFFF;
$t11 = $l1 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t12 = ($l4 === 0);
if ($t12) { break 2; }
$l5 = ($l5 + 88) & 0xFFFFFFFF;
$t13 = C6448::f6448($l5, $l2);
$l6 = $t13;
$l2 = ($l2 + 88) & 0xFFFFFFFF;
$t14 = $l6;
if ($t14) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l1 + 60; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l2 = ord($__astroCompiler_M[$t15]);
do {
do {
$t16 = $l0 + 60; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l4 = ord($__astroCompiler_M[$t16]);
$t17 = ($l4 === 2);
if ($t17) { break 1; }
$t18 = (($l2 & 255) === 2);
if ($t18) { break 1; }
$t19 = C6429::f6429(($l0 + 32) & 0xFFFFFFFF, ($l1 + 32) & 0xFFFFFFFF);
$t20 = $t19;
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = ($l4 !== 2);
if ($t21) { break 2; }
$t22 = (($l2 & 255) !== 2);
if ($t22) { break 2; }
} while (false);
$t23 = $l0 + 72; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = $l1 + 72; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t23])) !== (ord($__astroCompiler_M[$t24])));
if ($t25) { break 1; }
$t26 = C6273::f6273(($l0 + 64) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
$l3 = $t26;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
