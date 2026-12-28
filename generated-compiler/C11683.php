<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11683 {
public static function f11683($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
do {
$l3 = unpack('q', pack('e', $l0))[1];
$l9 = ((__shru64($l3, 52)) & 0xFFFFFFFF);
$l10 = $l9 & 2047;
$t0 = $l10;
if ($t0) { break 1; }
$l3 = unpack('q', pack('e', ($l0 * (9.223372036854776E+18))))[1];
$l10 = (((__shru64($l3, 52)) & 0xFFFFFFFF)) & 2047;
$l10 = ($l10) ? (($l10 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
do {
$l4 = unpack('q', pack('e', $l1))[1];
$l11 = ((__shru64($l4, 52)) & 0xFFFFFFFF);
$l12 = $l11 & 2047;
$t1 = $l12;
if ($t1) { break 1; }
$l4 = unpack('q', pack('e', ($l1 * (9.223372036854776E+18))))[1];
$l13 = (((__shru64($l4, 52)) & 0xFFFFFFFF)) & 2047;
$l12 = ($l13) ? (($l13 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
do {
$l5 = unpack('q', pack('e', $l2))[1];
$l14 = ((__shru64($l5, 52)) & 0xFFFFFFFF);
$l13 = $l14 & 2047;
$t2 = $l13;
if ($t2) { break 1; }
$l5 = unpack('q', pack('e', ($l2 * (9.223372036854776E+18))))[1];
$l13 = (((__shru64($l5, 52)) & 0xFFFFFFFF)) & 2047;
$l13 = ($l13) ? (($l13 + 4294967233) & 0xFFFFFFFF) : 2048;
} while (false);
do {
do {
$t3 = (__s32($l10) > __s32(2046));
if ($t3) { break 1; }
$t4 = (__s32($l12) < __s32(2047));
if ($t4) { break 2; }
} while (false);
$s0 = ($l0 * $l1) + $l2;
return $s0;
} while (false);
$l15 = ($l13 + 4294966220) & 0xFFFFFFFF;
do {
$t5 = (__s32($l13) < __s32(2047));
if ($t5) { break 1; }
$s0 = (($l15 === 971)) ? $l2 : ($l0 * $l1);
return $s0;
} while (false);
$l16 = $l9 & 2048;
$l11 = $l11 & 2048;
$l9 = $l14 & 2048;
$l5 = (($l5 << (1 & 63)) & 9007199254740990) | 9007199254740992;
$l4 = $l4 << (1 & 63);
$l6 = ((__shru64($l4, 32)) & 2097151) | 2097152;
$l3 = $l3 << (1 & 63);
$l7 = $l3 & 4294967294;
$l4 = $l4 & 4294967294;
$l3 = ((__shru64($l3, 32)) & 2097151) | 2097152;
$l8 = __add64((__mul64($l6, $l7)), (__mul64($l4, $l3)));
$t6 = __add64((__shru64($l8, 32)), (__mul64($l6, $l3)));
$l3 = $l8 << (32 & 63);
$l4 = __add64($l3, (__mul64($l4, $l7)));
$l6 = __add64($t6, (((int)(__ltu64($l4, $l3)))));
do {
do {
$l10 = ((($l10 + $l12) & 0xFFFFFFFF) + 4294965144) & 0xFFFFFFFF;
$l12 = ($l15 - $l10) & 0xFFFFFFFF;
$t7 = (__s32($l12) < __s32(1));
if ($t7) { break 1; }
do {
$t8 = ($l12 > 63);
if ($t8) { break 1; }
$l3 = $l5 << ($l12 & 63);
$l5 = __shru64($l5, (((64 - $l12) & 0xFFFFFFFF)));
break 3;
} while (false);
$l10 = ($l13 + 4294966156) & 0xFFFFFFFF;
do {
$l13 = ($l12 + 4294967232) & 0xFFFFFFFF;
$t9 = $l13;
if ($t9) { break 1; }
$l3 = 0;
break 3;
} while (false);
do {
$t10 = ($l12 <= 127);
if ($t10) { break 1; }
$l4 = 1;
$l6 = 0;
$l3 = 0;
break 3;
} while (false);
$l3 = 0;
$l7 = ((128 - $l12) & 0xFFFFFFFF);
$l8 = $l13;
$l4 = (($l6 << ($l7 & 63)) | (__shru64($l4, $l8))) | (((int)((($l4 << ($l7 & 63)) !== 0))));
$l6 = __shru64($l6, $l8);
break 2;
} while (false);
do {
$t11 = ($l15 !== $l10);
if ($t11) { break 1; }
$l10 = $l15;
$l3 = $l5;
$l5 = 0;
break 2;
} while (false);
do {
$t12 = ($l12 >= 4294967233);
if ($t12) { break 1; }
$l3 = 1;
$l5 = 0;
break 2;
} while (false);
$l3 = __shru64($l5, (((0 - $l12) & 0xFFFFFFFF)));
$l7 = $l5 << (((($l12 + 64) & 0xFFFFFFFF)) & 63);
$l5 = 0;
$l3 = $l3 | (((int)(($l7 !== 0))));
} while (false);
do {
do {
do {
do {
$l13 = $l11 ^ $l16;
$t13 = ($l13 !== $l9);
if ($t13) { break 1; }
$l4 = __add64($l3, $l4);
$l3 = __add64((__add64($l5, $l6)), (((int)(__ltu64($l4, $l3)))));
break 2;
} while (false);
$l7 = __sub64($l4, $l3);
do {
do {
$l3 = __sub64((__sub64($l6, $l5)), (((int)(__ltu64($l4, $l3)))));
$t14 = ($l3 <= -1);
if ($t14) { break 1; }
$l4 = $l7;
$l9 = $l13;
break 2;
} while (false);
$l9 = (int)(($l16 === $l11));
$l4 = __sub64(0, $l7);
$l3 = __sub64(((($l7 !== 0)) ? -1 : 0), $l3);
} while (false);
$t15 = ($l3 === 0);
if ($t15) { break 2; }
} while (false);
$l5 = __clz64($l3);
$l13 = ((($l5 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l6 = $l13;
$l3 = (($l3 << ($l6 & 63)) | (__shru64($l4, (__sub64(65, $l5))))) | (((int)((($l4 << ($l6 & 63)) !== 0))));
$l10 = ($l10 + 64) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$l3 = __clz64($l4);
$t17 = ($l3 !== 0);
if ($t17) { break 2; }
$l3 = (__shru64($l4, 1)) | ($l4 & 1);
$l13 = 4294967295;
break 3;
} while (false);
$s0 = ($l0 * $l1) + $l2;
return $s0;
} while (false);
$l13 = ((($l3 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l3 = $l4 << ($l13 & 63);
} while (false);
$l0 = (float)(($l9) ? (__sub64(0, $l3)) : $l3);
do {
$l10 = ($l10 - $l13) & 0xFFFFFFFF;
$t18 = (__s32($l10) > __s32(4294966211));
if ($t18) { break 1; }
do {
$t19 = ($l10 !== 4294966211);
if ($t19) { break 1; }
do {
$l2 = ($l9) ? (-9.223372036854776E+18) : (9.223372036854776E+18);
$t20 = ($l2 == $l0);
if ($t20) { break 1; }
$t21 = (($l3 & 2047) === 0);
if ($t21) { break 3; }
$l3 = (($l3 & 1) | (__shru64($l3, 1))) | 4611686018427387904;
$l0 = (float)(($l9) ? (__sub64(0, $l3)) : $l3);
$l0 = ($l0 + $l0) - $l2;
$l2 = $l0 * (1.8928834978668395E-270);
$t22 = C11698::f11698((($l2 * $l2) * ($l0 - $l0)) + $l0, $l10);
$s0 = $t22;
return $s0;
} while (false);
$s0 = ((__f32(($l0 * (1.2744734909236908E-57))))) * (1.8928834978668395E-270);
return $s0;
} while (false);
$l3 = (((($l3 & 1023) === 0)) ? 0 : 1024) | ($l3 & -1024);
$l0 = (float)(($l9) ? (__sub64(0, $l3)) : $l3);
} while (false);
$t23 = C11698::f11698($l0, $l10);
return $t23;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
