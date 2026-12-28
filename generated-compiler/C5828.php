<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5828 {
public static function f5828($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 28; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$t2 = C5305::f5305($l5, ($l4 + 28) & 0xFFFFFFFF);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = ord($__astroCompiler_M[$t4]);
break 2;
} while (false);
$l7 = 1;
do {
do {
do {
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } elseif ($t6 === 2) { break 4; } else { break 2; }
} while (false);
$t7 = $l1 + 48; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C5827::f5827($l0, unpack('V', $__astroCompiler_M, $t7)[1], $l2);
$l7 = $t8 & 255;
break 2;
} while (false);
$t9 = $l1 + 48; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C5931::f5931(($l4 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 24) & 0xFFFFFFFF);
$t10 = $l4 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5380::f5380($l3, $l6, ($l6 + (((unpack('V', $__astroCompiler_M, $t11)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t12 = $l1 + 48; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C5931::f5931(($l4 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t12)[1]) + 24) & 0xFFFFFFFF);
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = ((unpack('V', $__astroCompiler_M, $t13)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t15 = $l6;
if ($t15) { break 1; }
$l7 = 0;
break 3;
} while (false);
$t16 = C5829::f5829($l0, $l8, $l2, $l3);
$l7 = $t16;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l7 = $l7 & 255;
$t17 = ($l7 === 0);
if ($t17) { continue 1; }
break;
}
} while (false);
$t18 = C5767::f5767($l5, $l1, $l7);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
