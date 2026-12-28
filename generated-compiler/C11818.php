<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11818 {
public static function f11818($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = $l3;
$l5 = $l3;
do {
do {
do {
do {
do {
do {
$l6 = (((($l2 + 3) & 0xFFFFFFFF) & 4294967292) - $l2) & 0xFFFFFFFF;
$t0 = ($l3 < $l6);
if ($t0) { break 1; }
$l7 = (($l3 - $l6) & 0xFFFFFFFF) & 7;
$l4 = ($l3 - $l7) & 0xFFFFFFFF;
$t1 = ($l3 < $l7);
if ($t1) { break 2; }
$l5 = $l6;
} while (false);
$t2 = ($l4 === $l3);
if ($t2) { break 2; }
$l8 = (0 - $l4) & 0xFFFFFFFF;
$l6 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l7 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = (($l2 + $l6) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === $l7);
if ($t4) { break 4; }
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t5 = ((($l8 + $l6) & 0xFFFFFFFF) === 4294967295);
if ($t5) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l4, $l3, $l3, 1259572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l7 = __mul32(($l1 & 255), 16843009);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = $l4;
$t6 = ($l6 <= $l5);
if ($t6) { break 2; }
$l4 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l9 + $l6) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = (unpack('V', $__astroCompiler_M, $t7)[1]) ^ $l7;
$t8 = (($l8 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = (unpack('V', $__astroCompiler_M, $t8)[1]) ^ $l7;
$t9 = ((((((16843008 - $l10) & 0xFFFFFFFF) | $l10) & (((16843008 - $l8) & 0xFFFFFFFF) | $l8)) & 2155905152) === 2155905152);
if ($t9) { continue 1; }
break;
}
} while (false);
$t10 = ($l6 > $l3);
if ($t10) { break 3; }
$l7 = 0;
do {
$t11 = $l6;
if ($t11) { break 1; }
break 3;
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l4 = $l1 & 255;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = (($l2 + $l6) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === $l4);
if ($t13) { break 2; }
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t14 = ($l6 !== 4294967295);
if ($t14) { continue 1; }
break;
}
break 2;
} while (false);
$l7 = 1;
} while (false);
$t15 = $l0 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
C11770::f11770(0, $l6, $l3, 1259556);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
