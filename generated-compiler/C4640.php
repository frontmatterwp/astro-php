<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4640 {
public static function f4640($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
break 2;
} while (false);
do {
do {
$t1 = C5957::f5957($l3, $l2);
$l5 = $t1;
$t2 = ($l5 > 3);
if ($t2) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l2 >= $l3);
if ($t3) { break 4; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ($l1 === (ord($__astroCompiler_M[$t4])));
if ($t5) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = __mul32(($l1 & 255), 16843009);
$l7 = (unpack('V', $__astroCompiler_M, $t6)[1]) ^ $l6;
$t7 = (((((16843008 - $l7) & 0xFFFFFFFF) | $l7) & 2155905152) === 2155905152);
if ($t7) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l2 >= $l3);
if ($t8) { break 4; }
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ($l1 === (ord($__astroCompiler_M[$t9])));
if ($t10) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = (($l2 & 4294967292) + 4) & 0xFFFFFFFF;
do {
$t11 = ($l5 > 8);
if ($t11) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = ($l2 >= $l3);
if ($t12) { break 4; }
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ($l1 === (ord($__astroCompiler_M[$t13])));
if ($t14) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = ($l2 > $l7);
if ($t15) { break 2; }
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = (unpack('V', $__astroCompiler_M, $t16)[1]) ^ $l6;
$t17 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$t18 = (($l2 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = (unpack('V', $__astroCompiler_M, $t18)[1]) ^ $l6;
$t19 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t19) { break 2; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l2 >= $l3);
if ($t20) { break 3; }
$t21 = $l2; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ($l1 === (ord($__astroCompiler_M[$t21])));
if ($t22) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$t23 = $l0 + 4; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
