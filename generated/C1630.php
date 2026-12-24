<?php
namespace AstroPHP\Internal\Generated;
final class C1630 {
public static function f1630($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4;
if ($t1) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l6 = $l3 & 7;
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
$l10 = $l9 ^ 8387220255154660723;
$l11 = $l9 ^ 7237128888997146499;
do {
do {
$l7 = $l3 & 4294967288;
$t3 = $l7;
if ($t3) { break 1; }
$l10 = $l10;
$l9 = $l11;
$l11 = 7816392313619706465;
$l12 = 8317987319222330741;
$l5 = 0;
break 2;
} while (false);
$l9 = 7816392313619706465;
$l11 = $l11;
$l10 = $l10;
$l5 = 0;
$l12 = 8317987319222330741;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t4 = (($l2 + $l5) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l13 = unpack('P', $__astroPHP_M, $t4)[1];
$l10 = $l13 ^ $l10;
$l14 = __add64($l10, $l9);
$l9 = $l11;
$l12 = __add64($l12, $l9);
$l11 = $l12 ^ (__rotl64($l9, 13));
$l15 = __add64($l14, $l11);
$l16 = __rotl64($l15, 32);
$l9 = $l16;
$l15 = $l15 ^ (__rotl64($l11, 17));
$l11 = $l15;
$l10 = $l14 ^ (__rotl64($l10, 16));
$l12 = __add64($l10, (__rotl64($l12, 32)));
$l14 = (__rotl64($l10, 21)) ^ $l12;
$l10 = $l14;
$l8 = ($l5 + 8) & 0xFFFFFFFF;
$l5 = $l8;
$l13 = $l12 ^ $l13;
$l12 = $l13;
$t5 = ($l8 < $l7);
if ($t5) { continue 1; }
break;
}
$l10 = $l14;
$l9 = $l15;
$l11 = $l16;
$l12 = $l13;
$l5 = $l7;
} while (false);
$l8 = $l5;
$l12 = $l12;
$l13 = $l11;
$l9 = $l9;
$l10 = $l10;
$l5 = 0;
$l11 = 0;
do {
$t6 = ($l6 < 4);
if ($t6) { break 1; }
$l5 = 4;
$t7 = (($l2 + $l8) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l11 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
$l11 = $l11;
do {
do {
$l5 = $l5;
$t8 = (($l5 | 1) < $l6);
if ($t8) { break 1; }
$l7 = $l5;
$l11 = $l11;
break 2;
} while (false);
$l7 = $l5 | 2;
$t9 = (((($l2 + $l8) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$l11 = (((ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8))) << (((($l5 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l11;
} while (false);
$l11 = $l11;
do {
do {
$l5 = $l7;
$t10 = ($l5 < $l6);
if ($t10) { break 1; }
$l11 = $l11;
break 2;
} while (false);
$t11 = (($l2 + (($l5 + $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l11 = ((ord($__astroPHP_M[$t11])) << (((($l5 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l11;
} while (false);
$l11 = $l11;
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l5 === 0);
if ($t13) { break 2; }
$l7 = 0;
do {
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l11 = $l11 | ($l3 << (56 & 63));
$l10 = $l11 ^ $l10;
$l13 = __add64($l10, $l13);
$l10 = $l13 ^ (__rotl64($l10, 16));
$l12 = __add64($l12, $l9);
$l14 = __add64($l10, (__rotl64($l12, 32)));
$l9 = $l12 ^ (__rotl64($l9, 13));
$t16 = $l14 ^ $l11;
$l11 = __add64($l13, $l9);
$l9 = $l11 ^ (__rotl64($l9, 17));
$l12 = __add64($t16, $l9);
$l9 = $l12 ^ (__rotl64($l9, 13));
$l10 = (__rotl64($l10, 21)) ^ $l14;
$l11 = __add64($l10, ((__rotl64($l11, 32)) ^ 238));
$l13 = __add64($l9, $l11);
$l9 = $l13 ^ (__rotl64($l9, 17));
$l11 = (__rotl64($l10, 16)) ^ $l11;
$l10 = __add64($l11, (__rotl64($l12, 32)));
$t17 = __rotl64($l9, 13);
$l9 = __add64($l9, $l10);
$l12 = $t17 ^ $l9;
$l11 = (__rotl64($l11, 21)) ^ $l10;
$l10 = __add64($l11, (__rotl64($l13, 32)));
$t18 = __rotl64($l12, 17);
$l12 = __add64($l12, $l10);
$l13 = $t18 ^ $l12;
$l11 = (__rotl64($l11, 16)) ^ $l10;
$l9 = __add64($l11, (__rotl64($l9, 32)));
$l10 = __add64($l13, $l9);
$l13 = (__rotl64($l13, 13)) ^ $l10;
$l9 = (__rotl64($l11, 21)) ^ $l9;
$l11 = __add64($l9, (__rotl64($l12, 32)));
$l12 = __add64($l13, $l11);
$l14 = __rotl64($l12, 32);
$l9 = (__rotl64($l9, 16)) ^ $l11;
$l11 = __rotl64($l9, 21);
$l12 = (__rotl64($l13, 17)) ^ $l12;
$l13 = ($l14 ^ $l11) ^ $l12;
$l8 = ((unpack('V', $__astroPHP_M, $t15)[1]) + (((__remu((((__shru64($l13, 32)) & 0xFFFFFFFF)), $l4)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t19 = $l8 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l12 = $l12 ^ 221;
$l9 = __add64($l9, (__rotl64($l10, 32)));
$l10 = __add64($l12, $l9);
$l9 = $l11 ^ $l9;
$t20 = __rotl64($l9, 16);
$l9 = __add64($l9, $l14);
$l11 = $t20 ^ $l9;
$l14 = __add64((__rotl64($l10, 32)), $l11);
$l11 = $l14 ^ (__rotl64($l11, 21));
$l10 = (__rotl64($l12, 13)) ^ $l10;
$l9 = __add64($l10, $l9);
$t21 = __rotl64($l11, 16);
$l11 = __add64($l11, (__rotl64($l9, 32)));
$l12 = $t21 ^ $l11;
$l9 = $l9 ^ (__rotl64($l10, 17));
$l10 = __add64($l9, $l14);
$t22 = __rotl64($l12, 21);
$l12 = __add64($l12, (__rotl64($l10, 32)));
$l14 = $t22 ^ $l12;
$l9 = (__rotl64($l9, 13)) ^ $l10;
$l11 = __add64($l9, $l11);
$l10 = __add64($l14, (__rotl64($l11, 32)));
$l9 = (__rotl64($l9, 17)) ^ $l11;
$l9 = (__rotl64($l9, 13)) ^ (__add64($l9, $l12));
$t23 = (__rotl64(((__rotl64($l14, 16)) ^ $l10), 21)) ^ (__rotl64($l9, 17));
$l9 = __add64($l9, $l10);
$t24 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = ((unpack('V', $__astroPHP_M, $t14)[1]) + (((__remu((((((unpack('V', $__astroPHP_M, $t19)[1]) + (((($t23 ^ (__shru64($l9, 32))) ^ $l9) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (__mul32((unpack('V', $__astroPHP_M, $t24)[1]), (($l13 & 0xFFFFFFFF))))) & 0xFFFFFFFF), $l5)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t25 = $l5 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l8 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = ($l8 !== $l3);
if ($t26) { break 1; }
$t27 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = C1937::f1937(unpack('V', $__astroPHP_M, $t27)[1], $l2, $l8);
$l7 = (int)(($t28 === 0));
} while (false);
$l8 = ($l5 + 8) & 0xFFFFFFFF;
$l5 = ($l7) ? $l5 : 0;
} while (false);
$t29 = $l0 + 4; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
return;
} while (false);
C1910::f1910(1116808);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
