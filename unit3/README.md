To run the unit tests, simply run

    python3 unit.py
    echo $?

The unit tests shoudld be run with a network connection and 
on a UNix system (i.e. Linux or Mac OS)

These tests will leave 1 in status ($?) is there was 
a problem and 0 if they all passed.

To leave out the samples that use the network, run

    python3 unit.py --offline

GitHub runs the offline tests when `code3` or `unit3` changes. See
`.github/workflows/python-samples.yml`.
