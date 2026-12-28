<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9009 {
public static function f9009($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C244::f244(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C7387::f7387($l2, $l0, 46);
$t3 = $t2;
if ($t3) { break 1; }
$l3 = 1;
$t4 = C7387::f7387($l2, $l0, 47);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = C7387::f7387($l2, $l0, 35);
$t7 = $t6;
if ($t7) { break 2; }
$t8 = C7381::f7381($l2, $l0);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l0 === 0);
if ($t10) { break 2; }
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l4 = ord($__astroCompiler_M[$t11]);
$t12 = (((($l4 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { break 1; }
$t13 = ((((($l4 & 223) + 4294967231) & 0xFFFFFFFF) & 255) <= 25);
if ($t13) { break 1; }
$t14 = ((($l4 + 4294967251) & 0xFFFFFFFF) < 2);
if ($t14) { break 1; }
$t15 = ($l4 === 43);
if ($t15) { break 1; }
$l3 = 0;
$t16 = ($l4 !== 58);
if ($t16) { break 4; }
$l3 = 1;
break 4;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
