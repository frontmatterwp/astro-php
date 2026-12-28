<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5952 {
public static function f5952($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l5 = ($l2 + $l3) & 0xFFFFFFFF;
do {
do {
$t1 = ($l3 > 3);
if ($t1) { break 1; }
$l3 = $l1 & 255;
$l6 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l6 >= $l5);
if ($t2) { break 4; }
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ($l3 === (ord($__astroCompiler_M[$t3])));
if ($t4) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = __mul32(($l1 & 255), 16843009);
$l6 = (unpack('V', $__astroCompiler_M, $t5)[1]) ^ $l7;
$t6 = (((((16843008 - $l6) & 0xFFFFFFFF) | $l6) & 2155905152) === 2155905152);
if ($t6) { break 1; }
$l3 = $l1 & 255;
$l6 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l6 >= $l5);
if ($t7) { break 4; }
$t8 = $l6; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ($l3 === (ord($__astroCompiler_M[$t8])));
if ($t9) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = (($l2 & 4294967292) + 4) & 0xFFFFFFFF;
do {
$t10 = ($l3 > 8);
if ($t10) { break 1; }
$l3 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t11 = ($l6 >= $l5);
if ($t11) { break 4; }
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ($l3 === (ord($__astroCompiler_M[$t12])));
if ($t13) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l5 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l6 > $l8);
if ($t14) { break 2; }
$t15 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = (unpack('V', $__astroCompiler_M, $t15)[1]) ^ $l7;
$t16 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) !== 2155905152);
if ($t16) { break 2; }
$t17 = (($l6 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = (unpack('V', $__astroCompiler_M, $t17)[1]) ^ $l7;
$t18 = (((((16843008 - $l3) & 0xFFFFFFFF) | $l3) & 2155905152) !== 2155905152);
if ($t18) { break 2; }
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l6 >= $l5);
if ($t19) { break 3; }
$t20 = $l6; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ($l3 === (ord($__astroCompiler_M[$t20])));
if ($t21) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 - $l2) & 0xFFFFFFFF;
$l4 = 1;
break 2;
} while (false);
} while (false);
$t22 = $l0 + 4; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
