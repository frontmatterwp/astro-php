<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5126 {
public static function f5126($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
$l3 = 1;
$l4 = 0;
break 2;
} while (false);
do {
$l5 = __divu($l2, 3);
$l6 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l4 = (($l2 - (__mul32($l5, 3))) & 0xFFFFFFFF) ? (($l6 + 4) & 0xFFFFFFFF) : $l6;
$t1 = (__s32($l4) <= __s32(4294967295));
if ($t1) { break 1; }
C73::f73();
do {
$t2 = C69::f69($l4, 1);
$l3 = $t2;
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$l6 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t4 = ($l2 < 26);
if ($t4) { break 1; }
$l7 = 0;
break 2;
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t5 = ($l2 > 7);
if ($t5) { break 1; }
$l8 = __remu(($l2 & 255), 3);
$l9 = ($l1 + (($l2 - $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 3;
} while (false);
$t6 = $l1; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l10 = unpack('P', $__astroCompiler_M, $t6)[1];
$l11 = ((($l10 << (56 & 63)) | (($l10 & 65280) << (40 & 63))) | ((($l10 & 16711680) << (24 & 63)) | (($l10 & 4278190080) << (8 & 63)))) | ((((__shru64($l10, 8)) & 4278190080) | ((__shru64($l10, 24)) & 16711680)) | (((__shru64($l10, 40)) & 65280) | (__shru64($l10, 56))));
$l10 = 58;
$l5 = $l6;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l10 === 10);
if ($t7) { break 2; }
$t8 = ((((__shru64($l11, $l10)) & 0xFFFFFFFF)) & 63) + 1143104; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l5; $t10 = ord($__astroCompiler_M[$t8]); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, -6);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 4294967290) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 6) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = ($l1 < $l9);
if ($t11) { break 1; }
do {
do {
do {
$t12 = $l8;
if ($t12 === 0) { break 10; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 2; } else { break 10; }
} while (false);
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l5 = ord($__astroCompiler_M[$t13]);
$l1 = (($l5 << (4 & 31)) & 0xFFFFFFFF) & 48;
$l7 = 61;
break 2;
} while (false);
$t14 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l5 = ord($__astroCompiler_M[$t14]);
$t15 = $l1 + 1; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l7 = ord($__astroCompiler_M[$t15]);
$l1 = ((($l5 << (4 & 31)) & 0xFFFFFFFF) & 48) | ($l7 >> (4 & 31));
$t16 = ((((($l7 << (2 & 31)) & 0xFFFFFFFF) & 60) + 1143104) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l7 = ord($__astroCompiler_M[$t16]);
} while (false);
$t17 = $l6 + 3; $t18 = 61; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l6 + 2; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 1143104; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = $l6 + 1; $t23 = ord($__astroCompiler_M[$t21]); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = (($l5 & 252) >> (2 & 31)) + 1143104; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = $l6; $t26 = ord($__astroCompiler_M[$t24]); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
break 7;
} while (false);
$t27 = $l1 + 1; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = $l1; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 2; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l5 = ((((ord($__astroCompiler_M[$t27])) << (16 & 31)) & 0xFFFFFFFF) | (((ord($__astroCompiler_M[$t28])) << (8 & 31)) & 0xFFFFFFFF)) | (((ord($__astroCompiler_M[$t29])) << (24 & 31)) & 0xFFFFFFFF);
$l2 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = 18;
$l7 = $l6;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t30 = ($l5 === 4294967290);
if ($t30) { break 2; }
$t31 = (($l2 >> ($l5 & 31)) & 63) + 1143104; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = $l7; $t33 = ord($__astroCompiler_M[$t31]); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967290) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 3) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t34 = ($l7 !== 4);
if ($t34) { break 1; }
$l2 = ($l2 + 4294967272) & 0xFFFFFFFF;
continue 3;
} while (false);
$t35 = $l1; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$l10 = unpack('P', $__astroCompiler_M, $t35)[1];
$l11 = ((($l10 << (56 & 63)) | (($l10 & 65280) << (40 & 63))) | ((($l10 & 16711680) << (24 & 63)) | (($l10 & 4278190080) << (8 & 63)))) | ((((__shru64($l10, 8)) & 4278190080) | ((__shru64($l10, 24)) & 16711680)) | (((__shru64($l10, 40)) & 65280) | (__shru64($l10, 56))));
$l10 = 58;
$l5 = $l6;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t36 = ($l10 === 10);
if ($t36) { break 2; }
$t37 = ((((__shru64($l11, $l10)) & 0xFFFFFFFF)) & 63) + 1143104; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = $l5; $t39 = ord($__astroCompiler_M[$t37]); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, -6);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 6) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11732::f11732(1, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1143024, 37, 1143064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11735::f11735($l0, $l3, $l4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
